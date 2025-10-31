<?php
include 'db.php';

// --- STANDART GÜVENLİK KONTROLÜ (Admin) ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu sayfaya erişim yetkiniz yok.'];
    header('Location: index.php');
    exit();
}
// ---------------------------------------------

include 'backend_header.php'; // $csrf_token değişkenini bu dosya oluşturuyor
?>

<div class="card">
    <div class="card-header">
        <h1>Süper Admin Paneli</h1>
    </div>
    <div class="card-body">
        <p class="lead">Hoş geldiniz, <?php echo htmlspecialchars($_SESSION['user_fullname']); ?>. Lütfen yapmak istediğiniz işlemi seçin.</p>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Firma Yönetimi</h5>
                        <p class="card-text">Yeni otobüs firmaları ekleyin, mevcutları düzenleyin veya silin.</p>
                        <a href="firma_yonetimi.php" class="btn btn-primary">Firmaları Yönet</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Firma Admin Yönetimi</h5>
                        <p class="card-text">Firma yetkilileri oluşturun ve firmalara atayın.</p>
                        <a href="firma_admin_yonetimi.php" class="btn btn-primary">Firma Adminlerini Yönet</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Genel Kupon Yönetimi</h5>
                        <p class="card-text">Tüm firmalarda