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

// GET status
if($_SERVER['REQUEST_METHOD'] === 'GET' && $_GET['action'] === 'status') {
    $now = time();
    
    // Check active time entry
    $stmt = $db->query("SELECT * FROM time_entries WHERE user_id = ? AND status = 'active' LIMIT 1", [$userId]);
    $activeEntry = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $onBreak = false;
    $clockInTime = null;
    $todayWorked = 0;
    $todayBreak = 0;
    
    if($activeEntry) {
        $clockInTime = strtotime($activeEntry['clock_in']);
        
        // Check active break
        $stmt = $db->query("SELECT * FROM breaks WHERE time_entry_id = ? AND end_time IS NULL LIMIT 1", [$activeEntry['id']]);
        $activeBreak = $stmt->fetch(PDO::FETCH_ASSOC);
        $onBreak = !!$activeBreak;
        
        // Calculate today total
        $today = date('Y-m-d');
        $stmt = $db->query("SELECT SUM(total_seconds) AS total FROM time_entries WHERE user_id = ? AND DATE(clock_in) = ?", [$userId, $today]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $todayWorked = $row['total'] + ($now - $clockInTime);
        
        // Break time
        $stmt = $db->query("SELECT SUM(total_seconds) AS total FROM breaks WHERE time_entry_id = ?", [$activeEntry['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $todayBreak = $row['total'];
        if($onBreak) $todayBreak += ($now - strtotime($activeBreak['start_time']));
    }
    
    echo json_encode([
        'working' => !!$activeEntry,
        'onBreak' => $onBreak,
        'clockInTime' => $clockInTime,
        'todayWorked' => $todayWorked,
        'todayBreak' => $todayBreak,
        'userName' => $_SESSION['user_name']
    ]);
    exit;
}

// POST actions
$input = json_decode(file_get_contents('php://input'), true);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch($input['action']) {
        case 'clockin':
            $db->query("INSERT INTO time_entries (user_id, clock_in) VALUES (?, datetime('now'))", [$userId]);
            echo json_encode(['success' => true]);
            break;
            
        case 'clockout':
            $stmt = $db->query("SELECT * FROM time_entries WHERE user_id = ? AND status = 'active' LIMIT 1", [$userId]);
            $entry = $stmt->fetch(PDO::FETCH_ASSOC);
            $total = time() - strtotime($entry['clock_in']);
            $db->query("UPDATE time_entries SET clock_out = datetime('now'), total_seconds = ?, status = 'completed' WHERE id = ?", [$total, $entry['id']]);
            // End any active break
            $db->query("UPDATE breaks SET end_time = datetime('now') WHERE time_entry_id = ? AND end_time IS NULL", [$entry['id']]);
            echo json_encode(['success' => true]);
            break;
            
        case 'startbreak':
            $stmt = $db->query("SELECT id FROM time_entries WHERE user_id = ? AND status = 'active' LIMIT 1", [$userId]);
            $entry = $stmt->fetch(PDO::FETCH_ASSOC);
            $db->query("INSERT INTO breaks (time_entry_id, start_time) VALUES (?, datetime('now'))", [$entry['id']]);
            echo json_encode(['success' => true]);
            break;
            
        case 'endbreak':
            $stmt = $db->query("SELECT * FROM breaks WHERE time_entry_id IN (SELECT id FROM time_entries WHERE user_id = ? AND status = 'active') AND end_time IS NULL LIMIT 1", [$userId]);
            $break = $stmt->fetch(PDO::FETCH_ASSOC);
            $total = time() - strtotime($break['start_time']);
            $db->query("UPDATE breaks SET end_time = datetime('now'), total_seconds = ? WHERE id = ?", [$total, $break['id']]);
            echo json_encode(['success' => true]);
            break;
    }
}
?>