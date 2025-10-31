<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_POST['coupon_id'])) { header('Location: kupon_yonetimi.php'); exit(); }

$coupon_id = $_POST['coupon_id'];
$company_id = $_SESSION['user_company_id'];
$code = $_POST['code'];
$discount_rate = $_POST['discount_rate'];
$usage_limit = $_POST['usage_limit'];
$expiration_date = $_POST['expiration_date'];

try {
    $stmt_check = $db->prepare("SELECT id FROM coupons WHERE id = ? AND company_id = ?");
    $stmt_check->execute([$coupon_id, $company_id]);

    if ($stmt_check->rowCount() > 0) {
        $sql = "UPDATE coupons SET code = ?, discount_rate = ?, usage_limit = ?, expiration_date = ? WHERE id = ?";
        $stmt_update = $db->prepare($sql);
        $stmt_update->execute([$code, $discount_rate, $usage_limit, $expiration_date, $coupon_id]);
        $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Kupon başarıyla güncellendi.'];
        header("Location: kupon_yonetimi.php");
        exit();
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Güncelleme yetkiniz olmayan bir kuponu düzenlemeye çalıştınız.'];
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu kupon kodu daha önce kullanılmış.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    }
}
header("Location: kupon_duzenle.php?id=" . $coupon_id);
exit();
?>