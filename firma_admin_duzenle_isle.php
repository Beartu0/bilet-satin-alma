<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu işlemi yapma yetkiniz yok.'];
    header('Location: index.php'); exit();
}
if (!isset($_POST['admin_id'])) { header('Location: firma_admin_yonetimi.php'); exit(); }

$admin_id = $_POST['admin_id'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$company_id = $_POST['company_id'];

try {
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET fullname = ?, email = ?, password = ?, company_id = ? WHERE id = ?");
        $stmt->execute([$fullname, $email, $hashed_password, $company_id, $admin_id]);
    } else {
        $stmt = $db->prepare("UPDATE users SET fullname = ?, email = ?, company_id = ? WHERE id = ?");
        $stmt->execute([$fullname, $email, $company_id, $admin_id]);
    }
    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Firma Admin bilgileri başarıyla güncellendi.'];
    header("Location: firma_admin_yonetimi.php");
    exit();
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: Bu e-posta adresi başka bir kullanıcı tarafından kullanılıyor.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    }
    header("Location: firma_admin_duzenle.php?id=" . $admin_id);
    exit();
}
?>