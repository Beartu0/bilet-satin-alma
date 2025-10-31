<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapmak için giriş yapmalısınız.'];
    header('Location: giris.php');
    exit();
}
if (!isset($_POST['trip_id'], $_POST['seat_number'])) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Eksik bilgi gönderildi.'];
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$trip_id = $_POST['trip_id'];
$seat_number = $_POST['seat_number'];
$coupon_code = $_POST['coupon_code'];
$coupon_id = null;
$discount_rate = 0;

try {
    $stmt_trip = $db->prepare("SELECT price, company_id FROM trips WHERE id = ?");
    $stmt_trip->execute([$trip_id]);
    $trip = $stmt_trip->fetch(PDO::FETCH_ASSOC);
    $original_price = $trip['price'];

    if (!empty($coupon_code)) {
        $stmt_coupon = $db->prepare("SELECT * FROM coupons WHERE code = ? AND expiration_date >= date('now')");
        $stmt_coupon->execute([$coupon_code]);
        $coupon = $stmt_coupon->fetch(PDO::FETCH_ASSOC);
        if ($coupon && ($coupon['company_id'] === null || $coupon['company_id'] == $trip['company_id'])) {
            $discount_rate = $coupon['discount_rate'];
            $coupon_id = $coupon['id'];
        }
    }
    
    $final_price = $original_price * (1 - ($discount_rate / 100));

    $stmt_user = $db->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt_user->execute([$user_id]);
    if ($stmt_user->fetchColumn() < $final_price) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Yetersiz bakiye! Bilet satın alınamadı.'];
        header('Location: sefer_detay.php?id=' . $trip_id);
        exit();
    }

    $stmt_seat = $db->prepare("SELECT id FROM tickets WHERE trip_id = ? AND seat_number = ? AND status = 'ACTIVE'");
    $stmt_seat->execute([$trip_id, $seat_number]);
    if ($stmt_seat->fetch()) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Üzgünüz, bu koltuk siz işlem yaparken başkası tarafından satın alındı.'];
        header('Location: sefer_detay.php?id=' . $trip_id);
        exit();
    }

    $db->beginTransaction();
    $stmt_update_balance = $db->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt_update_balance->execute([$final_price, $user_id]);
    $stmt_insert_ticket = $db->prepare("INSERT INTO tickets (user_id, trip_id, seat_number, price_paid, coupon_id) VALUES (?, ?, ?, ?, ?)");
    $stmt_insert_ticket->execute([$user_id, $trip_id, $seat_number, $final_price, $coupon_id]);
    $db->commit();
    
    $_SESSION['user_balance'] -= $final_price;
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Biletiniz başarıyla satın alındı!'];
    header("Location: biletlerim.php");
    exit();

} catch (PDOException $e) {
    if ($db->inTransaction()) { $db->rollBack(); }
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'İşlem sırasında bir hata oluştu: ' . $e->getMessage()];
    header('Location: sefer_detay.php?id=' . $trip_id);
    exit();
}
?>