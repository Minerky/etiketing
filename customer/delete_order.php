<?php
require_once __DIR__ . '/../koneksi/db.php';

$username = trim($_POST['username'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orders.php' . ($username !== '' ? ('?username=' . urlencode($username)) : ''));
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;

if ($order_id <= 0) {
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('ID pesanan tidak valid')) : ('?msg=' . urlencode('ID pesanan tidak valid'));
    header('Location: orders.php' . $qs);
    exit;
}

$mysqli = db_connect();

// Resolve user_id from username
$user_id = null;
if ($username !== '') {
    if ($stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1')) {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $resu = $stmt->get_result();
        if ($row = $resu->fetch_assoc()) { $user_id = (int)$row['id']; }
        $stmt->close();
    }
}
if ($user_id === null) {
    $mysqli->close();
    header('Location: ../login.php');
    exit;
}

// Check if order belongs to user and is completed (confirmed or cancelled)
$sql = 'SELECT id, status FROM orders WHERE id = ? AND user_id = ? AND (status = "confirmed" OR status = "cancelled") LIMIT 1';
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('ii', $order_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) {
    $mysqli->close();
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('Pesanan tidak ditemukan atau tidak dapat dihapus')) : ('?msg=' . urlencode('Pesanan tidak ditemukan atau tidak dapat dihapus'));
    header('Location: orders.php' . $qs);
    exit;
}

$mysqli->begin_transaction();
try {
    // Delete transaction first (foreign key)
    $stmt = $mysqli->prepare('DELETE FROM `transactions` WHERE order_id = ?');
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $stmt->close();

    // Delete order
    $stmt = $mysqli->prepare('DELETE FROM orders WHERE id = ?');
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $stmt->close();

    $mysqli->commit();
    $msg = 'Pesanan berhasil dihapus';
} catch (Throwable $e) {
    $mysqli->rollback();
    $msg = 'Gagal menghapus pesanan: ' . $e->getMessage();
}

$mysqli->close();
$qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode($msg)) : ('?msg=' . urlencode($msg));
header('Location: orders.php' . $qs);
exit;
