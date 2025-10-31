<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}

$code = $_POST['code'];
$discount_rate = $_POST['discount_rate'];
$usage_limit = $_POST['usage_limit'];
$expiration_date = $_POST['expiration_date'];
$company_id = $_SESSION['user_company_id']; 

try {
    $stmt = $db->prepare("INSERT INTO coupons (code, discount_rate, usage_limit, expiration_date, company_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$code, $discount_rate, $usage_limit, $expiration_date, $company_id]);

    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Yeni kupon başarıyla eklendi.'];
    header("Location: kupon_yonetimi.php");
    exit();

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu kupon kodu daha önce kullanılmış.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    }
    header("Location: kupon_ekle.php");
    exit();
}
?>