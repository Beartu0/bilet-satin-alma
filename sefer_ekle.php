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

<div class="card">
    <div class="card-header"><h2>Yeni Sefer Ekle</h2></div>
    <div class="card-body">
        <form action="sefer_ekle_isle.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="departure_location" class="form-label">Kalkış Yeri:</label>
                    <input type="text" id="departure_location" name="departure_location" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="arrival_location" class="form-label">Varış Yeri:</label>
                    <input type="text" id="arrival_location" name="arrival_location" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="departure_time" class="form-label">Kalkış Zamanı:</label>
                    <input type="datetime-local" id="departure_time" name="departure_time" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="arrival_time" class="form-label">Tahmini Varış Zamanı:</label>
                    <input type="datetime-local" id="arrival_time" name="arrival_time" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Fiyat (TL):</label>
                    <input type="number" id="price" name="price" step="0.01" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="seat_count" class="form-label">Toplam Koltuk Sayısı:</label>
                    <input type="number" id="seat_count" name="seat_count" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Seferi Ekle</button>
            <a href="firma_panel.php" class="btn btn-secondary">Panele Geri Dön</a>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>