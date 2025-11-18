<?php
require_once __DIR__ . '/koneksi/db.php';

$username = trim($_GET['username'] ?? '');
$role = 'customer';

if ($username !== '') {
    $mysqli = db_connect();
    if ($stmt = $mysqli->prepare('SELECT role FROM users WHERE username = ? LIMIT 1')) {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $role = strtolower((string)$row['role']);
        }
        $stmt->close();
    }
    $mysqli->close();
}

$qs = $username !== '' ? ('?username=' . urlencode($username)) : '';

if ($role === 'admin') {
    header('Location: admin/index.php' . $qs);
    exit;
}

header('Location: customer/index.php' . $qs);
exit;
