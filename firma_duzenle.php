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

// --- SAYFANIN KENDİ MANTIĞI ---
if (!isset($_GET['id'])) { 
    $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Düzenlenecek firma seçilmedi.'];
    header('Location: firma_yonetimi.php'); 
    exit(); 
}

$company_id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM companies WHERE id = ?");
$stmt->execute([$company_id]);
$firma = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$firma) { 
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Böyle bir firma bulunamadı.'];
    header('Location: firma_yonetimi.php'); 
    exit(); 
}
// --------------------------------
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h2>Firmayı Düzenle</h2></div>
            <div class="card-body">
                <form action="firma_duzenle_isle.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="company_id" value="<?php echo $firma['id']; ?>">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Firma Adı:</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($firma['name']); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                    <a href="firma_yonetimi.php" class="btn btn-secondary">Geri Dön</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>