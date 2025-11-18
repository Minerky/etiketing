<?php
require_once __DIR__ . '/../koneksi/db.php';

$admin = trim($_GET['username'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orders.php' . ($admin !== '' ? ('?username=' . urlencode($admin)) : ''));
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$action = isset($_POST['action']) ? strtolower(trim($_POST['action'])) : '';

if ($order_id <= 0 || !in_array($action, ['approve','reject'], true)) {
    $qs = $admin !== '' ? ('?username=' . urlencode($admin) . '&msg=' . urlencode('Input tidak valid')) : ('?msg=' . urlencode('Input tidak valid'));
    header('Location: orders.php' . $qs);
    exit;
}

$mysqli = db_connect();

// Ambil order + tiket (pakai seats)
$sql = 'SELECT o.id, o.ticket_id, o.qty, o.status, t.seats
        FROM orders o
        JOIN tickets t ON t.id = o.ticket_id
        WHERE o.id = ?
        LIMIT 1';
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $order_id);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) {
    $mysqli->close();
    $qs = $admin !== '' ? ('?username=' . urlencode($admin) . '&msg=' . urlencode('Order tidak ditemukan')) : ('?msg=' . urlencode('Order tidak ditemukan'));
    header('Location: orders.php' . $qs);
    exit;
}

if (strtolower((string)$order['status']) !== 'pending') {
    $mysqli->close();
    $qs = $admin !== '' ? ('?username=' . urlencode($admin) . '&msg=' . urlencode('Order bukan pending')) : ('?msg=' . urlencode('Order bukan pending'));
    header('Location: orders.php' . $qs);
    exit;
}

$mysqli->begin_transaction();
try {
    if ($action === 'approve') {
        // Kurangi kursi secara aman
        $qty = (int)$order['qty'];
        $ticket_id = (int)$order['ticket_id'];

        $stmt = $mysqli->prepare('UPDATE tickets SET seats = seats - ? WHERE id = ? AND seats >= ?');
        $stmt->bind_param('iii', $qty, $ticket_id, $qty);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new Exception('Kursi tidak mencukupi untuk approve');
        }
        $stmt->close();

        $stmt = $mysqli->prepare('UPDATE orders SET status = "confirmed" WHERE id = ? AND status = "pending"');
        $stmt->bind_param('i', $order_id);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new Exception('Gagal update status order');
        }
        $stmt->close();

        // Update status transaksi menjadi verified
        $stmt = $mysqli->prepare('UPDATE `transactions` SET status = "verified" WHERE order_id = ?');
        $stmt->bind_param('i', $order_id);
        $stmt->execute();
        $stmt->close();
    } else { // reject
        $stmt = $mysqli->prepare('UPDATE orders SET status = "cancelled" WHERE id = ? AND status = "pending"');
        $stmt->bind_param('i', $order_id);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            throw new Exception('Gagal update status order');
        }
        $stmt->close();

        // Tandai transaksi rejected
        $stmt = $mysqli->prepare('UPDATE `transactions` SET status = "rejected" WHERE order_id = ?');
        $stmt->bind_param('i', $order_id);
        $stmt->execute();
        $stmt->close();
    }

    $mysqli->commit();
    $msg = ($action === 'approve') ? 'Order disetujui' : 'Order ditolak';
} catch (Throwable $e) {
    $mysqli->rollback();
    $msg = $e->getMessage();
}

$mysqli->close();
$qs = $admin !== '' ? ('?username=' . urlencode($admin) . '&msg=' . urlencode($msg)) : ('?msg=' . urlencode($msg));
header('Location: orders.php' . $qs);
exit;
