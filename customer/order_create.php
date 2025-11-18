<?php
require_once __DIR__ . '/../koneksi/db.php';

$username = trim($_POST['username'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tickets.php' . ($username !== '' ? ('?username=' . urlencode($username)) : ''));
    exit;
}

$ticket_id = isset($_POST['ticket_id']) ? (int)$_POST['ticket_id'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;
$passenger_name = trim($_POST['passenger_name'] ?? '');

if ($ticket_id <= 0 || $qty <= 0 || $passenger_name === '') {
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('Input tidak valid')) : ('?msg=' . urlencode('Input tidak valid'));
    header('Location: tickets.php' . $qs);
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
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('User tidak ditemukan')) : ('?msg=' . urlencode('User tidak ditemukan'));
    header('Location: tickets.php' . $qs);
    exit;
}

$stmt = $mysqli->prepare('SELECT id, price, seats FROM tickets WHERE id = ? LIMIT 1');
if (!$stmt) {
    $err = $mysqli->error;
    $mysqli->close();
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('Query gagal: ' . $err)) : ('?msg=' . urlencode('Query gagal: ' . $err));
    header('Location: tickets.php' . $qs);
    exit;
}
$stmt->bind_param('i', $ticket_id);
$stmt->execute();
$res = $stmt->get_result();
$ticket = $res->fetch_assoc();
$stmt->close();

if (!$ticket) {
    $mysqli->close();
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('Tiket tidak ditemukan')) : ('?msg=' . urlencode('Tiket tidak ditemukan'));
    header('Location: tickets.php' . $qs);
    exit;
}

// Pastikan kursi cukup (kursi akan dikurangi saat admin approve)
if ((int)$ticket['seats'] < $qty) {
    $mysqli->close();
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode('Kursi tidak mencukupi')) : ('?msg=' . urlencode('Kursi tidak mencukupi'));
    header('Location: tickets.php' . $qs);
    exit;
}

// Buat order (status pending) dan transaction (status unpaid)
$amount = (float)$ticket['price'] * $qty;
$now = date('Y-m-d H:i:s');

$mysqli->begin_transaction();
try {
    $stmt = $mysqli->prepare('INSERT INTO orders (user_id, ticket_id, passenger_name, qty, total, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) { throw new Exception('Prepare orders insert gagal: ' . $mysqli->error); }
    $status = 'pending';
    $stmt->bind_param('iisiiss', $user_id, $ticket_id, $passenger_name, $qty, $amount, $status, $now);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    $stmt = $mysqli->prepare('INSERT INTO `transactions` (order_id, amount, status, created_at) VALUES (?, ?, ?, ?)');
    if (!$stmt) { throw new Exception('Prepare transactions insert gagal: ' . $mysqli->error); }
    $tstatus = 'waiting';
    $stmt->bind_param('idss', $order_id, $amount, $tstatus, $now);
    $stmt->execute();
    $stmt->close();

    $mysqli->commit();
} catch (Throwable $e) {
    $mysqli->rollback();
    $mysqli->close();
    $qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode($e->getMessage())) : ('?msg=' . urlencode($e->getMessage()));
    header('Location: tickets.php' . $qs);
    exit;
}

$mysqli->close();

$detail_msg = "Pesanan berhasil dibuat!\n\n" .
              "Nama Penumpang: $passenger_name\n" .
              "Jumlah Tiket: $qty\n" .
              "Total Harga: Rp " . number_format($amount, 0, ',', '.') . "\n\n" .
              "Status: Menunggu validasi admin";

$qs = $username !== '' ? ('?username=' . urlencode($username) . '&msg=' . urlencode($detail_msg)) : ('?msg=' . urlencode($detail_msg));
header('Location: orders.php' . $qs);
exit;
