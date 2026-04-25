<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Protect routes
$protected = ['dashboard', 'history', 'projects', 'admin', 'register', 'hr'];
if (in_array($page, $protected) && !isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

// Role-based access
if ($page === 'admin' && ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ?page=dashboard'); exit;
}
if ($page === 'register' && ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ?page=dashboard'); exit;
}
if ($page === 'hr' && !in_array($_SESSION['user_role'] ?? '', ['admin', 'hr'])) {
    header('Location: ?page=dashboard'); exit;
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeFlow</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<nav class="nav">
    <?php $r = $_SESSION['user_role'] ?? 'employee'; ?>
    <?php if ($r === 'admin'): ?>
        <a href="?page=admin"    <?= $page==='admin'    ? 'class="nav-active"' : '' ?>>👑 Dashboard</a>
        <a href="?page=hr"       <?= $page==='hr'       ? 'class="nav-active"' : '' ?>>🏢 HR</a>
        <a href="?page=register" <?= $page==='register' ? 'class="nav-active"' : '' ?>>➕ Add User</a>
    <?php elseif ($r === 'hr'): ?>
        <a href="?page=hr"        <?= $page==='hr'        ? 'class="nav-active"' : '' ?>>🏢 HR Dashboard</a>
        <a href="?page=dashboard" <?= $page==='dashboard' ? 'class="nav-active"' : '' ?>>⏱ My Time</a>
        <a href="?page=history"   <?= $page==='history'   ? 'class="nav-active"' : '' ?>>📊 History</a>
    <?php else: ?>
        <a href="?page=dashboard" <?= $page==='dashboard' ? 'class="nav-active"' : '' ?>>⏱ Dashboard</a>
        <a href="?page=history"   <?= $page==='history'   ? 'class="nav-active"' : '' ?>>📊 History</a>
        <a href="?page=projects"  <?= $page==='projects'  ? 'class="nav-active"' : '' ?>>📋 Projects</a>
    <?php endif; ?>
    <span style="margin-left:auto; padding:6px 12px; color:#64748b;">
        <?= htmlspecialchars($_SESSION['user_name']) ?>
        <span style="font-size:11px; background:#e2e8f0; padding:2px 6px; border-radius:4px; margin-left:4px;">
            <?= htmlspecialchars($r) ?>
        </span>
    </span>
    <a href="?page=logout" style="color:#dc2626;">Logout</a>
</nav>
<?php endif; ?>

<?php
switch ($page) {
    case 'login':     include 'login.php';     break;
    case 'dashboard': include 'dashboard.php'; break;
    case 'history':   include 'history.php';   break;
    case 'projects':  include 'projects.php';  break;
    case 'admin':     include 'admin.php';     break;
    case 'register':  include 'register.php';  break;
    case 'hr':        include 'hr.php';        break;
    case 'logout':
        session_destroy();
        header('Location: ?page=login');
        exit;
    default:
        include 'login.php';
}
?>

<script src="js/app.js"></script>
</body>
</html>