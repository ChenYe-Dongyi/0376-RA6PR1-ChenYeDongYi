<?php
session_start();
require_once __DIR__ . '/../../src/config/database.php';

header('Content-Type: application/json');

$role    = $_SESSION['user_role'] ?? '';
$isAdmin = ($role === 'admin');
$isHR    = ($role === 'hr');

if (!$isAdmin && !$isHR) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = Database::getInstance();

// ── GET ───────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'all_status') {
        $today = date('Y-m-d');
        $stmt  = $db->query(
            "SELECT u.id, u.name, u.department,
                te.clock_in, te.total_seconds,
                EXISTS(SELECT 1 FROM breaks b WHERE b.time_entry_id = te.id AND b.end_time IS NULL) as on_break
             FROM users u
             LEFT JOIN time_entries te ON u.id = te.user_id AND te.status = 'active'
             WHERE u.role IN ('employee','hr')"
        );
        $employees = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hoursStmt = $db->query(
                "SELECT SUM(total_seconds) FROM time_entries WHERE user_id = ? AND DATE(clock_in) = ?",
                [$row['id'], $today]
            );
            $projStmt = $db->query(
                "SELECT p.name FROM project_logs pl
                 JOIN projects p ON pl.project_id = p.id
                 WHERE pl.user_id = ? AND pl.end_time IS NULL LIMIT 1",
                [$row['id']]
            );
            $employees[] = [
                'id'          => $row['id'],
                'name'        => $row['name'],
                'department'  => $row['department'] ?? 'General',
                'working'     => !!$row['clock_in'],
                'on_break'    => !!$row['on_break'],
                'clock_in'    => $row['clock_in'],
                'today_hours' => $hoursStmt->fetchColumn() ?: 0,
                'project'     => $projStmt->fetchColumn() ?: null,
            ];
        }
        echo json_encode($employees);
        exit;
    }

    if ($action === 'project_summary') {
        $stmt = $db->query(
            "SELECT p.id, p.name, p.description,
                COALESCE(SUM(pl.total_seconds), 0) as total,
                COUNT(DISTINCT pa.user_id) as employees
             FROM projects p
             LEFT JOIN project_logs pl ON p.id = pl.project_id
             LEFT JOIN project_assignments pa ON p.id = pa.project_id
             GROUP BY p.id ORDER BY p.name"
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($action === 'list_users') {
        if (!$isAdmin) { echo json_encode(['error' => 'Admin only']); exit; }
        $stmt = $db->query(
            "SELECT id, name, email, role, department, schedule_start, schedule_end FROM users ORDER BY name"
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($action === 'list_projects') {
        if (!$isAdmin) { echo json_encode(['error' => 'Admin only']); exit; }
        $stmt = $db->query(
            "SELECT p.id, p.name, p.description,
                GROUP_CONCAT(u.name, ', ') as members,
                GROUP_CONCAT(pa.user_id, ',') as member_ids
             FROM projects p
             LEFT JOIN project_assignments pa ON p.id = pa.project_id
             LEFT JOIN users u ON pa.user_id = u.id
             GROUP BY p.id ORDER BY p.name"
        );
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($projects as &$p) {
            $p['member_ids'] = $p['member_ids']
                ? array_map('intval', array_unique(explode(',', $p['member_ids'])))
                : [];
        }
        echo json_encode($projects);
        exit;
    }

    if ($action === 'hr_report') {
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $stmt = $db->query(
            "SELECT u.id, u.name, u.department, u.schedule_start, u.schedule_end,
                DATE(te.clock_in) as day, SUM(te.total_seconds) as day_total
             FROM users u
             LEFT JOIN time_entries te ON u.id = te.user_id AND DATE(te.clock_in) >= ?
             WHERE u.role IN ('employee','hr')
             GROUP BY u.id, DATE(te.clock_in)
             ORDER BY u.name, day",
            [$weekStart]
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($action === 'list_incidents') {
        $stmt = $db->query(
            "SELECT i.*, u.name as user_name FROM incidents i
             JOIN users u ON i.user_id = u.id ORDER BY i.created_at DESC"
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($action === 'list_absences') {
        $stmt = $db->query(
            "SELECT a.*, u.name as user_name FROM absences a
             JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC"
        );
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    echo json_encode(['error' => 'Unknown action']);
    exit;
}

// ── POST ──────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input  = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    $adminOnly = ['create_user','delete_user','update_user','create_project','delete_project','update_project'];
    if (in_array($action, $adminOnly) && !$isAdmin) {
        echo json_encode(['error' => 'Admin only']); exit;
    }

    if ($action === 'create_user') {
        $allowed  = ['employee', 'hr'];
        $userRole = in_array($input['role'] ?? '', $allowed) ? $input['role'] : 'employee';
        $hash     = password_hash($input['password'], PASSWORD_DEFAULT);
        $db->query(
            "INSERT INTO users (name, email, password, role, department, schedule_start, schedule_end)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                htmlspecialchars($input['name'], ENT_QUOTES, 'UTF-8'),
                filter_var($input['email'], FILTER_SANITIZE_EMAIL),
                $hash, $userRole,
                htmlspecialchars($input['department'] ?? 'General', ENT_QUOTES, 'UTF-8'),
                $input['schedule_start'] ?? '09:00',
                $input['schedule_end']   ?? '17:00',
            ]
        );
        $userId = $db->lastInsertId();
        $db->query("INSERT INTO project_assignments (user_id, project_id) SELECT ?, id FROM projects", [$userId]);
        echo json_encode(['success' => true, 'user_id' => $userId]);
        exit;
    }

    if ($action === 'update_user') {
        $id = (int)$input['id'];
        $setClauses = ['name = ?', 'email = ?', 'department = ?', 'schedule_start = ?', 'schedule_end = ?'];
        $params = [
            htmlspecialchars($input['name'] ?? '', ENT_QUOTES, 'UTF-8'),
            filter_var($input['email'] ?? '', FILTER_SANITIZE_EMAIL),
            htmlspecialchars($input['department'] ?? 'General', ENT_QUOTES, 'UTF-8'),
            $input['schedule_start'] ?? '09:00',
            $input['schedule_end']   ?? '17:00',
        ];
        if (!empty($input['password'])) {
            $setClauses[] = 'password = ?';
            $params[] = password_hash($input['password'], PASSWORD_DEFAULT);
        }
        $params[] = $id;
        $db->query("UPDATE users SET " . implode(', ', $setClauses) . " WHERE id = ?", $params);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete_user') {
        $id = (int)$input['id'];
        if ($id === (int)$_SESSION['user_id']) {
            echo json_encode(['error' => 'Cannot delete yourself']); exit;
        }
        $u = $db->query("SELECT role FROM users WHERE id = ?", [$id])->fetch(PDO::FETCH_ASSOC);
        if (!$u || $u['role'] === 'admin') {
            echo json_encode(['error' => 'Cannot delete this user']); exit;
        }
        $db->query("DELETE FROM project_assignments WHERE user_id = ?", [$id]);
        $db->query("DELETE FROM users WHERE id = ?", [$id]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'create_project') {
        $db->query("INSERT INTO projects (name, description) VALUES (?, ?)", [
            htmlspecialchars($input['name'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($input['description'] ?? '', ENT_QUOTES, 'UTF-8'),
        ]);
        $projectId = $db->lastInsertId();
        foreach (($input['member_ids'] ?? []) as $uid) {
            $db->query(
                "INSERT INTO project_assignments (user_id, project_id) VALUES (?, ?)",
                [(int)$uid, $projectId]
            );
        }
        echo json_encode(['success' => true, 'project_id' => $projectId]);
        exit;
    }

    if ($action === 'update_project') {
        $id = (int)$input['id'];
        $db->query("UPDATE projects SET name = ?, description = ? WHERE id = ?", [
            htmlspecialchars($input['name'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($input['description'] ?? '', ENT_QUOTES, 'UTF-8'),
            $id,
        ]);
        $db->query("DELETE FROM project_assignments WHERE project_id = ?", [$id]);
        foreach (($input['member_ids'] ?? []) as $uid) {
            $db->query(
                "INSERT INTO project_assignments (user_id, project_id) VALUES (?, ?)",
                [(int)$uid, $id]
            );
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete_project') {
        $id = (int)$input['id'];
        $db->query("DELETE FROM project_assignments WHERE project_id = ?", [$id]);
        $db->query("DELETE FROM project_logs WHERE project_id = ?", [$id]);
        $db->query("DELETE FROM projects WHERE id = ?", [$id]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'update_incident') {
        $allowed = ['approved', 'rejected'];
        $status  = in_array($input['status'], $allowed) ? $input['status'] : 'pending';
        $db->query("UPDATE incidents SET status = ? WHERE id = ?", [$status, (int)$input['id']]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'update_absence') {
        $allowed = ['approved', 'rejected'];
        $status  = in_array($input['status'], $allowed) ? $input['status'] : 'pending';
        $db->query("UPDATE absences SET status = ? WHERE id = ?", [$status, (int)$input['id']]);
        echo json_encode(['success' => true]);
        exit;
    }

    echo json_encode(['error' => 'Unknown action']);
    exit;
}

echo json_encode(['error' => 'Method not allowed']);
?>