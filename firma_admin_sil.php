<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_GET['id'])) { header('Location: firma_admin_yonetimi.php'); exit(); }

$admin_id_to_delete = $_GET['id'];

try {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role = 'Firma Admin'");
    $stmt->execute([$admin_id_to_delete]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Firma Admin kullanıcısı başarıyla silindi.'];
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
}
header("Location: firma_admin_yonetimi.php");
exit();
?>