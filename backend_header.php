<?php
// Oturumu, başlamamışsa başlat
// Bu, db.php'deki if(session_status() ... ) ile aynı işi yapar, çift kontrolden zarar gelmez.
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// GÜVENLİK GÜNCELLEMESİ (CSRF):
// Eğer kullanıcı için bir CSRF token'ı yoksa, oluşturalım.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token']; // Tüm panel sayfalarının bu değişkene erişebilmesi için
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Yönetim Paneli</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavBackend">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavBackend">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user_fullname'])): // Sadece giriş yapılmışsa göster ?>
        <li class="nav-item">
            <a class="nav-link" href="#">Yönetici: <?php echo htmlspecialchars($_SESSION['user_fullname']); ?></a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link btn btn-light text-dark ms-2" href="index.php">Siteyi Görüntüle</a>
        </li>
        <li class="nav-item">
            <a class="nav-link btn btn-danger text-white ms-2" href="cikis.php">Çıkış Yap</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">

<?php
// --- DÜZELTİLMİŞ FLASH MESAJ KODU BURADA ---
// Mesaj varsa gösterir ve GÖSTERDİKTEN SONRA TEMİZLER.
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message'];
    echo sprintf(
        '<div class="alert alert-%s alert-dismissible fade show" role="alert">
            %s
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>',
        $message['type'],
        htmlspecialchars($message['message'])
    );
    // DÜZELTME: Mesajı gösterdikten sonra session'dan temizle.
    unset($_SESSION['flash_message']);
}
// ---------------------------------------------
?>