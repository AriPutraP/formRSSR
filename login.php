<?php
require_once __DIR__ . '/auth.php';
mulaiSesi();

if (sudahLogin()) {
    header('Location: ' . AUTH_HALAMAN_UTAMA);
    exit;
}

header('Cache-Control: no-store');

$error = '';
$info = '';
$username = '';

if (isset($_GET['expired'])) $info = 'Sesi berakhir karena tidak aktif. Silakan login kembali.';
if (isset($_GET['keluar']))  $info = 'Anda telah keluar.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = strtolower(trim(isset($_POST['username']) ? (string)$_POST['username'] : ''));
    $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

    if (!csrfValid(isset($_POST['csrf']) ? $_POST['csrf'] : '')) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (strlen($username) > 100 || strlen($password) > 1024) {
        $error = 'Username atau password salah.';
    } else {
        $sisa = throttleSisaKunci($username);
        if ($sisa > 0) {
            $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . ceil($sisa / 60) . ' menit.';
        } elseif (loginCoba($username, $password)) {
            throttleReset($username);
            header('Location: ' . AUTH_HALAMAN_UTAMA);
            exit;
        } else {
            throttleGagal($username);
            $error = 'Username atau password salah.';
        }
    }
}

$belumAdaUser = empty(muatUsers());
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Cetak Dokumen</title>
<style>
    * { box-sizing: border-box; }
    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #f2f4f6;
        color: #222;
        margin: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .box {
        background: #fff;
        width: 100%;
        max-width: 380px;
        border-radius: 8px;
        padding: 28px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.12);
    }
    .logo { display: block; width: 70px; height: 70px; object-fit: contain; margin: 0 auto 10px auto; }
    h1 { font-size: 18px; text-align: center; margin: 0 0 4px 0; color: #0d6e6e; }
    .sub { text-align: center; font-size: 12px; color: #777; margin-bottom: 20px; }
    label { display: block; font-size: 12px; font-weight: bold; color: #555; margin-bottom: 4px; }
    input[type=text], input[type=password] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
        margin-bottom: 14px;
    }
    button {
        width: 100%;
        padding: 10px;
        background: #0d6e6e;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
    }
    button:hover { background: #0a5555; }
    .error { color: #b00020; background: #fdecea; border: 1px solid #f5c6cb; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
    .info { color: #155724; background: #d4edda; border: 1px solid #c3e6cb; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
    .warn { color: #7a5b00; background: #fff3cd; border: 1px solid #ffe69c; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
</style>
</head>
<body>
<div class="box">
    <img src="9119.jpg" alt="Logo" class="logo" onerror="this.style.display='none'">
    <h1>RSUD SAYANG RAKYAT</h1>
    <div class="sub">Cetak Dokumen Rekam Medis &mdash; silakan login</div>

    <?php if ($belumAdaUser): ?>
        <div class="warn">Belum ada pengguna terdaftar. Buat dulu dengan menjalankan <b>php buat_hash.php</b> di server, lalu tempel hasilnya ke <b>users.php</b>.</div>
    <?php endif; ?>
    <?php if ($info): ?><div class="info"><?php echo authE($info); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?php echo authE($error); ?></div><?php endif; ?>

    <form method="post" autocomplete="off">
        <input type="hidden" name="csrf" value="<?php echo authE(csrfToken()); ?>">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo authE($username); ?>" required autofocus>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
</div>
</body>
</html>
