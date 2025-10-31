<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}

$name = $_POST['name'];

try {
    $stmt = $db->prepare("INSERT INTO companies (name) VALUES (?)");
    $stmt->execute([$name]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Yeni firma başarıyla eklendi.'];
    header("Location: firma_yonetimi.php");
    exit();
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    header("Location: firma_ekle.php");
    exit();
}
?>