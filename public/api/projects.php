<?php
session_start();
require_once __DIR__ . '/../../src/config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];
$db = Database::getInstance();

if($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] === 'today') {
    $today = date('Y-m-d');
    $stmt = $db->query("SELECT pl.*, p.name FROM project_logs pl 
        JOIN projects p ON pl.project_id = p.id 
        WHERE pl.user_id = ? AND DATE(pl.start_time) = ? 
        ORDER BY pl.start_time DESC", [$userId, $today]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if($input['action'] === 'start') {
        $db->query("UPDATE project_logs SET end_time = datetime('now'), total_seconds = strftime('%s', 'now') - strftime('%s', start_time) 
            WHERE user_id = ? AND end_time IS NULL", [$userId]);
        
        $db->query("INSERT INTO project_logs (user_id, project_id, start_time) VALUES (?, ?, datetime('now'))", 
            [$userId, $input['project_id']]);
            
        echo json_encode(['success' => true]);
    }
    
    if($input['action'] === 'stop') {
        $stmt = $db->query("SELECT * FROM project_logs WHERE user_id = ? AND end_time IS NULL LIMIT 1", [$userId]);
        $log = $stmt->fetch(PDO::FETCH_ASSOC);
        if($log) {
            $total = time() - strtotime($log['start_time']);
            $db->query("UPDATE project_logs SET end_time = datetime('now'), total_seconds = ? WHERE id = ?", [$total, $log['id']]);
        }
        echo json_encode(['success' => true]);
    }
}
?>