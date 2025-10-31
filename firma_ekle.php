<?php
include 'db.php';

// --- STANDART GÜVENLİK KONTROLÜ (Admin) ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Bu sayfaya erişim yetkiniz yok.'];
    header('Location: index.php');
    exit();
}
// ---------------------------------------------

include 'backend_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h2>Yeni Firma Ekle</h2></div>
            <div class="card-body">
                <form action="firma_ekle_isle.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Firma Adı:</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Firmayı Ekle</button>
                    <a href="firma_yonetimi.php" class="btn btn-secondary">Geri Dön</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>