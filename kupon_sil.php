<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_GET['id'])) { header('Location: kupon_yonetimi.php'); exit(); }

$coupon_id = $_GET['id'];
$company_id = $_SESSION['user_company_id'];

try {
    $stmt_check = $db->prepare("SELECT id FROM coupons WHERE id = ? AND company_id = ?");
    $stmt_check->execute([$coupon_id, $company_id]);

    if ($stmt_check->rowCount() > 0) {
        $stmt_delete = $db->prepare("DELETE FROM coupons WHERE id = ?");
        $stmt_delete->execute([$coupon_id]);
        $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Kupon başarıyla silindi.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Silme yetkiniz olmayan bir kuponu silmeye çalıştınız.'];
    }
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
}
header("Location: kupon_yonetimi.php");
exit();
?>