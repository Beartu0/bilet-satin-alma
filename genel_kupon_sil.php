<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_GET['id'])) { header('Location: genel_kupon_yonetimi.php'); exit(); }

$coupon_id = $_GET['id'];

try {
    $stmt = $db->prepare("DELETE FROM coupons WHERE id = ? AND company_id IS NULL");
    $stmt->execute([$coupon_id]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Genel kupon başarıyla silindi.'];
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
}
header("Location: genel_kupon_yonetimi.php");
exit();
?>