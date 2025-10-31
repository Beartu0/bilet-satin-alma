<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_GET['id'])) { header('Location: firma_yonetimi.php'); exit(); }

$company_id = $_GET['id'];

try {
    $stmt = $db->prepare("DELETE FROM companies WHERE id = ?");
    $stmt->execute([$company_id]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Firma başarıyla silindi.'];
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Firma silinemedi. Muhtemelen bu firmaya bağlı seferler veya adminler var. ' . $e->getMessage()];
}
header("Location: firma_yonetimi.php");
exit();
?>