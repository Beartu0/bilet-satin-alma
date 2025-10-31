<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') { /* Güvenlik */ }

$company_id = $_SESSION['user_company_id'];
// ... formdan gelen diğer değişkenler ($departure_location, $price vb.) ...
$departure_location = $_POST['departure_location'];
$arrival_location = $_POST['arrival_location'];
$departure_time = $_POST['departure_time'];
$arrival_time = $_POST['arrival_time'];
$price = $_POST['price'];
$seat_count = $_POST['seat_count'];

try {
    $stmt = $db->prepare("INSERT INTO trips (company_id, departure_location, arrival_location, departure_time, arrival_time, price, seat_count) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$company_id, $departure_location, $arrival_location, $departure_time, $arrival_time, $price, $seat_count]);

    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Yeni sefer başarıyla eklendi.'];
    header("Location: firma_panel.php");
    exit();
} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Hata: ' . $e->getMessage()];
    header("Location: sefer_ekle.php");
    exit();
}
?>