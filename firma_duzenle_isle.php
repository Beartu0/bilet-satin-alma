<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_POST['company_id'])) { header('Location: firma_yonetimi.php'); exit(); }

$company_id = $_POST['company_id'];
$name = $_POST['name'];

try {
    $stmt = $db->prepare("UPDATE companies SET name = ? WHERE id = ?");
    $stmt->execute([$name, $company_id]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Firma başarıyla güncellendi.'];
    header("Location: firma_yonetimi.php");
    exit();
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    header("Location: firma_duzenle.php?id=" . $company_id);
    exit();
}
?>