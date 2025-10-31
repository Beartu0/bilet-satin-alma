<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$company_id = $_POST['company_id'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $db->prepare("INSERT INTO users (fullname, email, password, role, company_id) VALUES (?, ?, ?, 'Firma Admin', ?)");
    $stmt->execute([$fullname, $email, $hashed_password, $company_id]);
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Yeni Firma Admin kullanıcısı başarıyla oluşturuldu.'];
    header("Location: firma_admin_yonetimi.php");
    exit();
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu e-posta adresi zaten kayıtlı.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    }
    header("Location: firma_admin_ekle.php");
    exit();
}
?>