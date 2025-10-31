<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Yetkisiz erişim.'];
    header('Location: index.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$ticket_id = $_GET['id'];

try {
    $stmt = $db->prepare("SELECT tickets.id, tickets.price_paid, trips.departure_time FROM tickets JOIN trips ON tickets.trip_id = trips.id WHERE tickets.id = ? AND tickets.user_id = ? AND tickets.status = 'ACTIVE'");
    $stmt->execute([$ticket_id, $user_id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Böyle bir bilet bulunamadı veya iptal etme yetkiniz yok.'];
        header('Location: biletlerim.php');
        exit();
    }

    $time_diff_seconds = strtotime($ticket['departure_time']) - time();
    if ($time_diff_seconds < 3600) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Kalkışa 1 saatten az kaldığı için bilet iptal edilemez.'];
        header('Location: biletlerim.php');
        exit();
    }

    $db->beginTransaction();
    $refund_amount = $ticket['price_paid'];
    $stmt_refund = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt_refund->execute([$refund_amount, $user_id]);
    $stmt_cancel = $db->prepare("UPDATE tickets SET status = 'CANCELLED' WHERE id = ?");
    $stmt_cancel->execute([$ticket_id]);
    $db->commit();
    
    $_SESSION['user_balance'] += $refund_amount;
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Biletiniz başarıyla iptal edildi. Ücret iadesi yapıldı.'];
    header("Location: biletlerim.php");
    exit();

} catch (Exception $e) {
    if ($db->inTransaction()) { $db->rollBack(); }
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'İşlem sırasında bir hata oluştu: ' . $e->getMessage()];
    header('Location: biletlerim.php');
    exit();
}
?>