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
    $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Düzenlenecek sefer seçilmedi.'];
    header('Location: firma_panel.php'); 
    exit(); 
}

$trip_id = $_GET['id'];
$company_id = $_SESSION['user_company_id'];
$stmt = $db->prepare("SELECT * FROM trips WHERE id = ? AND company_id = ?");
$stmt->execute([$trip_id, $company_id]);
$sefer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sefer) { 
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Böyle bir sefer bulunamadı veya düzenleme yetkiniz yok.'];
    header('Location: firma_panel.php'); 
    exit(); 
}
// --------------------------------
?>

<div class="card">
    <div class="card-header"><h2>Seferi Düzenle</h2></div>
    <div class="card-body">
        <form action="sefer_duzenle_isle.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <input type="hidden" name="trip_id" value="<?php echo $sefer['id']; ?>">
            
             <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="departure_location" class="form-label">Kalkış Yeri:</label>
                    <input type="text" id="departure_location" name="departure_location" class="form-control" value="<?php echo htmlspecialchars($sefer['departure_location']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="arrival_location" class="form-label">Varış Yeri:</label>
                    <input type="text" id="arrival_location" name="arrival_location" class="form-control" value="<?php echo htmlspecialchars($sefer['arrival_location']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="departure_time" class="form-label">Kalkış Zamanı:</label>
                    <input type="datetime-local" id="departure_time" name="departure_time" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($sefer['departure_time'])); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="arrival_time" class="form-label">Tahmini Varış Zamanı:</label>
                    <input type="datetime-local" id="arrival_time" name="arrival_time" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($sefer['arrival_time'])); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Fiyat (TL):</label>
                    <input type="number" id="price" name="price" step="0.01" class="form-control" value="<?php echo htmlspecialchars($sefer['price']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="seat_count" class="form-label">Toplam Koltuk Sayısı:</label>
                    <input type="number" id="seat_count" name="seat_count" class="form-control" value="<?php echo htmlspecialchars($sefer['seat_count']); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
            <a href="firma_panel.php" class="btn btn-secondary">Panele Geri Dön</a>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>