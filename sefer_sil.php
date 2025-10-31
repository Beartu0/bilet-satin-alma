<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') { /* Güvenlik */ }
$trip_id = $_GET['id'];
$company_id = $_SESSION['user_company_id'];

try {
    $stmt_check = $db->prepare("SELECT id FROM trips WHERE id = ? AND company_id = ?");
    $stmt_check->execute([$trip_id, $company_id]);
    if ($stmt_check->rowCount() > 0) {
        $stmt_delete = $db->prepare("DELETE FROM trips WHERE id = ?");
        $stmt_delete->execute([$trip_id]);
        $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Sefer başarıyla silindi.'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Silme yetkiniz olmayan bir seferi silmeye çalıştınız.'];
    }
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
}
header("Location: firma_panel.php");
exit();
?>