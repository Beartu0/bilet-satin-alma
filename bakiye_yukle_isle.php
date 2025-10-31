<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['amount'])) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Yetkisiz erişim veya eksik bilgi.'];
    header('Location: bakiye_yukle.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$amount_to_add = (float)$_POST['amount'];

if ($amount_to_add <= 0) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Lütfen geçerli bir tutar giriniz.'];
    header('Location: bakiye_yukle.php');
    exit();
}

try {
    $stmt = $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt->execute([$amount_to_add, $user_id]);
    $_SESSION['user_balance'] += $amount_to_add;

    $_SESSION['flash_message'] = ['type' => 'success', 'message' => $amount_to_add . ' TL bakiye başarıyla yüklendi.'];
    header("Location: index.php");
    exit();

} catch (PDOException $e) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bakiye yüklenirken bir hata oluştu: ' . $e->getMessage()];
    header('Location: bakiye_yukle.php');
    exit();
}
?>