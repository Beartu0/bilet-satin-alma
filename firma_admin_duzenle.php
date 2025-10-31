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
    $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Düzenlenecek admin seçilmedi.'];
    header('Location: firma_admin_yonetimi.php'); 
    exit(); 
}

$admin_id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND role = 'Firma Admin'");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Böyle bir Firma Admin kullanıcısı bulunamadı.'];
    header('Location: firma_admin_yonetimi.php'); 
    exit(); 
}

// Dropdown için tüm firmaları çek
$firmalar = $db->query("SELECT * FROM companies ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
// --------------------------------
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h2>Firma Admini Düzenle</h2></div>
            <div class="card-body">
                <form action="firma_admin_duzenle_isle.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">

                    <div class="mb-3">
                        <label for="fullname" class="form-label">Ad Soyad:</label>
                        <input type="text" id="fullname" name="fullname" class="form-control" value="<?php echo htmlspecialchars($admin['fullname']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-posta:</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Yeni Şifre (Değiştirmek istemiyorsanız boş bırakın):</label>
                        <input type="password" id="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="company_id" class="form-label">Atanacak Firma:</label>
                        <select id="company_id" name="company_id" class="form-select" required>
                            <option value="">-- Firma Seçiniz --</option>
                            <?php foreach ($firmalar as $firma): ?>
                                <option value="<?php echo $firma['id']; ?>" <?php if($admin['company_id'] == $firma['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($firma['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                    <a href="firma_admin_yonetimi.php" class="btn btn-secondary">Geri Dön</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>