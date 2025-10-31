<?php
include 'db.php';

// --- STANDART GÜVENLİK KONTROLÜ (Firma Admin) ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Firma Admin') {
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
            <div class="card-header"><h2>Yeni Firma Kuponu Ekle</h2></div>
            <div class="card-body">
                <form action="kupon_ekle_isle.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Kupon Kodu (Örn: FIRMA20):</label>
                        <input type="text" id="code" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="discount_rate" class="form-label">İndirim Oranı (% olarak, sadece sayı):</label>
                        <input type="number" id="discount_rate" name="discount_rate" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="usage_limit" class="form-label">Kullanım Limiti:</label>
                        <input type="number" id="usage_limit" name="usage_limit" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="expiration_date" class="form-label">Son Kullanma Tarihi:</label>
                        <input type="date" id="expiration_date" name="expiration_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Kuponu Ekle</button>
                    <a href="kupon_yonetimi.php" class="btn btn-secondary">Geri Dön</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>