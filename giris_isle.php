<?php
include 'db.php';

// ADIM 3: BRUTE FORCE (RATE LIMITING) KORUMASI BAŞLANGICI
// Oturumda deneme sayacları yoksa başlatalım
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['login_blocked_until'] = 0;
}

// Kullanıcı engellenmiş mi diye kontrol et
if (time() < $_SESSION['login_blocked_until']) {
    $_SESSION['flash_message'] = [
        'type' => 'danger',
        'message' => 'Çok fazla hatalı giriş denemesi yaptınız. Lütfen 5 dakika sonra tekrar deneyin.'
    ];
    header('Location: giris.php');
    exit();
}
// -----------------------------------------------------------------

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    
    // BAŞARILI GİRİŞ
    // Oturum bilgilerini ayarla
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_fullname'] = $user['fullname'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_company_id'] = $user['company_id'];
    $_SESSION['user_balance'] = $user['balance'];

    // Brute force sayaçlarını sıfırla
    unset($_SESSION['login_attempts'], $_SESSION['login_blocked_until']);

    // Role göre doğru panele yönlendir
    if ($user['role'] === 'Admin') {
        header("Location: admin_panel.php");
    } elseif ($user['role'] === 'Firma Admin') {
        header("Location: firma_panel.php");
    } else {
        header("Location: index.php");
    }
    exit();

} else {
    // HATALI GİRİŞ
    $_SESSION['login_attempts']++;
    
    // Belirli sayıda denemeden sonra hesabı 5 dakika kilitle (örn: 5 deneme)
    if ($_SESSION['login_attempts'] >= 5) {
        $_SESSION['login_blocked_until'] = time() + 300; // 300 saniye = 5 dakika
        
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Çok fazla hatalı giriş denemesi yaptınız. Lütfen 5 dakika sonra tekrar deneyin.'
        ];
    } else {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Hata: E-posta veya şifre yanlış. Kalan deneme hakkı: ' . (5 - $_SESSION['login_attempts'])
        ];
    }
    
    header('Location: giris.php');
    exit();
}
?>