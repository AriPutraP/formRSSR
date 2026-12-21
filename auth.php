<?php
/**
 * auth.php - otentikasi sederhana untuk halaman cetak (konsul, Barthel Index, dll).
 *
 * Cara pakai di halaman baru:
 *     require_once __DIR__ . '/auth.php';
 *     wajibLogin();
 *     ...
 *     echo navbarHtml();   // tempatkan di dalam <div class="no-print">
 *
 * Menambah menu: buka komentar / tambah baris di menuAplikasi().
 */

define('AUTH_USERS_FILE', __DIR__ . '/users.php'); // sebaiknya dipindah ke luar folder web
define('AUTH_TIMEOUT', 1800);      // logout otomatis setelah 30 menit tidak aktif
define('AUTH_MAX_GAGAL', 5);       // maks percobaan gagal
define('AUTH_KUNCI_DETIK', 300);   // lama terkunci (5 menit)
define('AUTH_HALAMAN_UTAMA', 'cetak_konsul.php');

/** Daftar menu di navbar: file => label */
function menuAplikasi() {
    return [
        'cetak_konsul.php' => 'Hasil Konsul',
        // 'cetak_barthel.php' => 'Barthel Index',
    ];
}

function authE($v) {
    return htmlspecialchars($v === null ? '' : (string)$v, ENT_QUOTES, 'UTF-8');
}

function mulaiSesi() {
    if (session_status() === PHP_SESSION_ACTIVE) return;

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    if ($path === '') $path = '/';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('CETAKSESS');

    if (version_compare(PHP_VERSION, '7.3.0', '>=')) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => $path,
            'secure'   => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    } else {
        session_set_cookie_params(0, $path . '; samesite=Lax', '', $https, true);
    }
    session_start();
}

/* ---------- CSRF ---------- */
function csrfToken() {
    mulaiSesi();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrfValid($token) {
    mulaiSesi();
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

/* ---------- Pengguna ---------- */
function muatUsers() {
    $u = is_file(AUTH_USERS_FILE) ? include AUTH_USERS_FILE : [];
    return is_array($u) ? $u : [];
}

function loginCoba($username, $password) {
    $users = muatUsers();
    $ada = isset($users[$username]) && !empty($users[$username]['hash']);
    // hash palsu supaya waktu proses sama baik user ada maupun tidak
    $dummy = '$2y$10$' . str_repeat('a', 53);
    $ok = password_verify($password, $ada ? $users[$username]['hash'] : $dummy);

    if ($ok && $ada) {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        $_SESSION['nama'] = !empty($users[$username]['nama']) ? $users[$username]['nama'] : $username;
        $_SESSION['last'] = time();
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return true;
    }
    return false;
}

function userSekarang() {
    mulaiSesi();
    return isset($_SESSION['user']) ? ['user' => $_SESSION['user'], 'nama' => $_SESSION['nama']] : null;
}

function sudahLogin() {
    mulaiSesi();
    return !empty($_SESSION['user']) && (time() - (isset($_SESSION['last']) ? $_SESSION['last'] : 0)) <= AUTH_TIMEOUT;
}

function keluarSesi() {
    mulaiSesi();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** Panggil di baris paling atas halaman yang harus login. */
function wajibLogin() {
    mulaiSesi();
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    if ((time() - (isset($_SESSION['last']) ? $_SESSION['last'] : 0)) > AUTH_TIMEOUT) {
        keluarSesi();
        header('Location: login.php?expired=1');
        exit;
    }
    $_SESSION['last'] = time();
    // data rekam medis: jangan disimpan di cache browser
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
}

/* ---------- Pembatasan percobaan login (per IP dan per username) ---------- */
function throttleKeys($username) {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0';
    return ['ip:' . $ip, 'user:' . $username];
}
function throttlePath($key) {
    return sys_get_temp_dir() . '/cetak_login_' . md5($key) . '.json';
}
function throttleBaca($key) {
    $p = throttlePath($key);
    if (!is_file($p)) return ['n' => 0, 't' => 0];
    $d = json_decode(@file_get_contents($p), true);
    return is_array($d) ? $d : ['n' => 0, 't' => 0];
}
/** Sisa detik terkunci; 0 jika boleh mencoba. */
function throttleSisaKunci($username) {
    $sisa = 0;
    foreach (throttleKeys($username) as $k) {
        $d = throttleBaca($k);
        if ($d['n'] >= AUTH_MAX_GAGAL) {
            $s = $d['t'] + AUTH_KUNCI_DETIK - time();
            if ($s > $sisa) $sisa = $s;
        }
    }
    return $sisa;
}
function throttleGagal($username) {
    foreach (throttleKeys($username) as $k) {
        $d = throttleBaca($k);
        if ($d['n'] >= AUTH_MAX_GAGAL && time() - $d['t'] >= AUTH_KUNCI_DETIK) {
            $d['n'] = 0;
        }
        $d['n']++;
        $d['t'] = time();
        @file_put_contents(throttlePath($k), json_encode($d), LOCK_EX);
    }
}
function throttleReset($username) {
    foreach (throttleKeys($username) as $k) {
        @unlink(throttlePath($k));
    }
}

/* ---------- Navbar ---------- */
function navbarHtml() {
    $u = userSekarang();
    $aktif = basename($_SERVER['SCRIPT_NAME']);
    ob_start();
    ?>
    <style>
        .appnav { background:#0d6e6e; color:#fff; border-radius:8px; padding:8px 16px; margin-bottom:16px;
                  display:flex; align-items:center; gap:6px; flex-wrap:wrap; font-size:14px; }
        .appnav .brand { font-weight:bold; margin-right:12px; }
        .appnav a { color:#d8f0f0; text-decoration:none; padding:6px 12px; border-radius:5px; }
        .appnav a:hover { background:#0a5555; }
        .appnav a.aktif { background:#fff; color:#0d6e6e; font-weight:bold; }
        .appnav .kanan { margin-left:auto; display:flex; align-items:center; gap:10px; }
        .appnav form { margin:0; }
        .appnav button { background:#0a5555; padding:6px 12px; font-size:13px; }
        .appnav button:hover { background:#084444; }
    </style>
    <div class="appnav no-print">
        <span class="brand">Cetak Dokumen</span>
        <?php foreach (menuAplikasi() as $file => $label): ?>
            <a href="<?php echo authE($file); ?>" class="<?php echo $file === $aktif ? 'aktif' : ''; ?>"><?php echo authE($label); ?></a>
        <?php endforeach; ?>
        <div class="kanan">
            <span><?php echo authE($u ? $u['nama'] : ''); ?></span>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf" value="<?php echo authE(csrfToken()); ?>">
                <button type="submit">Keluar</button>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
