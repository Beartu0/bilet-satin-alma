<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_POST['coupon_id'])) { header('Location: genel_kupon_yonetimi.php'); exit(); }

$coupon_id = $_POST['coupon_id'];
$code = $_POST['code'];
$discount_rate = $_POST['discount_rate'];
$usage_limit = $_POST['usage_limit'];
$expiration_date = $_POST['expiration_date'];

try {
    $stmt = $db->prepare("UPDATE coupons SET code = ?, discount_rate = ?, usage_limit = ?, expiration_date = ? WHERE id = ? AND company_id IS NULL");
    $stmt->execute([$code, $discount_rate, $usage_limit, $expiration_date, $coupon_id]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Genel kupon başarıyla güncellendi.'];
    header("Location: genel_kupon_yonetimi.php");
    exit();
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu kupon kodu daha önce kullanılmış.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    }
    header("Location: genel_kupon_duzenle.php?id=" . $coupon_id);
    exit();
}
?>