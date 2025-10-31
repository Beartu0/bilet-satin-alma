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

// --- SAYFANIN KENDİ MANTIĞI ---
if (!isset($_GET['id'])) { 
    $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Düzenlenecek kupon seçilmedi.'];
    header('Location: kupon_yonetimi.php'); 
    exit(); 
}

$coupon_id = $_GET['id'];
$company_id = $_SESSION['user_company_id'];
$stmt = $db->prepare("SELECT * FROM coupons WHERE id = ? AND company_id = ?");
$stmt->execute([$coupon_id, $company_id]);
$kupon = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kupon) { 
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Böyle bir kupon bulunamadı veya düzenleme yetkiniz yok.'];
    header('Location: kupon_yonetimi.php'); 
    exit(); 
}
// --------------------------------
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h2>Firma Kuponunu Düzenle</h2></div>
            <div class="card-body">
                <form action="kupon_duzenle_isle.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="coupon_id" value="<?php echo $kupon['id']; ?>">

                    <div class="mb-3">
                        <label for="code" class="form-label">Kupon Kodu:</label>
                        <input type="text" id="code" name="code" class="form-control" value="<?php echo htmlspecialchars($kupon['code']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="discount_rate" class="form-label">İndirim Oranı (%):</label>
                        <input type="number" id="discount_rate" name="discount_rate" class="form-control" value="<?php echo htmlspecialchars($kupon['discount_rate']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="usage_limit" class="form-label">Kullanım Limiti:</label>
                        <input type="number" id="usage_limit" name="usage_limit" class="form-control" value="<?php echo htmlspecialchars($kupon['usage_limit']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="expiration_date" class="form-label">Son Kullanma Tarihi:</label>
                        <input type="date" id="expiration_date" name="expiration_date" class="form-control" value="<?php echo htmlspecialchars($kupon['expiration_date']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                    <a href="kupon_yonetimi.php" class="btn btn-secondary">Geri Dön</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>