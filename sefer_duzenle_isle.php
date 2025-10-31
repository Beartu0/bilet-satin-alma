<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') { /* Güvenlik */ }
$trip_id = $_POST['trip_id'];
$company_id = $_SESSION['user_company_id'];
// ... formdan gelen diğer değişkenler ...
$departure_location = $_POST['departure_location'];
$arrival_location = $_POST['arrival_location'];
$departure_time = $_POST['departure_time'];
$arrival_time = $_POST['arrival_time'];
$price = $_POST['price'];
$seat_count = $_POST['seat_count'];

try {
    $stmt_check = $db->prepare("SELECT id FROM trips WHERE id = ? AND company_id = ?");
    $stmt_check->execute([$trip_id, $company_id]);
    if ($stmt_check->rowCount() > 0) {
        $sql = "UPDATE trips SET departure_location = ?, arrival_location = ?, departure_time = ?, arrival_time = ?, price = ?, seat_count = ? WHERE id = ?";
        $stmt_update = $db->prepare($sql);
        $stmt_update->execute([$departure_location, $arrival_location, $departure_time, $arrival_time, $price, $seat_count, $trip_id]);
        $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Sefer başarıyla güncellendi.'];
        header("Location: firma_panel.php");
        exit();
    } else {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Güncelleme yetkiniz olmayan bir seferi düzenlemeye çalıştınız.'];
    }
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
}
header("Location: sefer_duzenle.php?id=" . $trip_id);
exit();
?>