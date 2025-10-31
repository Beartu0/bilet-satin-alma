<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}

$code = $_POST['code'];
$discount_rate = $_POST['discount_rate'];
$usage_limit = $_POST['usage_limit'];
$expiration_date = $_POST['expiration_date'];

try {
    $stmt = $db->prepare("INSERT INTO coupons (code, discount_rate, usage_limit, expiration_date, company_id) VALUES (?, ?, ?, ?, NULL)");
    $stmt->execute([$code, $discount_rate, $usage_limit, $expiration_date]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Yeni genel kupon başarıyla eklendi.'];
    header("Location: genel_kupon_yonetimi.php");
    exit();
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu kupon kodu daha önce kullanılmış.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    }
    header("Location: genel_kupon_ekle.php");
    exit();
}
?>