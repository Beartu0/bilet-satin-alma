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

// Sayfanın ana mantığı: Sadece bu firmanın kuponlarını çek
$company_id = $_SESSION['user_company_id'];
$stmt = $db->prepare("SELECT * FROM coupons WHERE company_id = ? ORDER BY expiration_date DESC");
$stmt->execute([$company_id]);
$kuponlar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1>Kupon Yönetimi (Firmanız)</h1>
        <a href="firma_panel.php" class="btn btn-secondary">Firma Paneline Dön</a>
    </div>
    <div class="card-body">
        <a href="kupon_ekle.php" class="btn btn-success mb-3">+ Yeni Kupon Ekle</a>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kupon Kodu</th>
                        <th>İndirim Oranı (%)</th>
                        <th>Kullanım Limiti</th>
                        <th>Son Kullanma Tarihi</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kuponlar)): ?>
                        <tr><td colspan="5" class="text-center">Firmanıza ait hiç kupon bulunmamaktadır.</td></tr>
                    <?php else: ?>
                        <?php foreach ($kuponlar as $kupon): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($kupon['code']); ?></td>
                                <td>% <?php echo htmlspecialchars($kupon['discount_rate']); ?></td>
                                <td><?php echo htmlspecialchars($kupon['usage_limit']); ?></td>
                                <td><?php echo date('d.m.Y', strtotime($kupon['expiration_date'])); ?></td>
                                <td class="text-end">
                                    <a href="kupon_duzenle.php?id=<?php echo $kupon['id']; ?>" class="btn btn-warning btn-sm">Düzenle</a>
                                    <a href="kupon_sil.php?id=<?php echo $kupon['id']; ?>&token=<?php echo $csrf_token; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bu kuponu silmek istediğinizden emin misiniz?');">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>