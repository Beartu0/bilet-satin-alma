<?php
include 'db.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $db->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$fullname, $email, $hashed_password]);
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'message' => 'Kayıt başarılı! Lütfen giriş yapın.'
    ];
    header("Location: giris.php");
    exit();

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu e-posta adresi zaten kayıtlı.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Kayıt sırasında bir hata oluştu: ' . $e->getMessage()];
    }
    header("Location: kayit.php");
    exit();
}
?>