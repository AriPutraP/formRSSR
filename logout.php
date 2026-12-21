<?php
require_once __DIR__ . '/auth.php';
mulaiSesi();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfValid(isset($_POST['csrf']) ? $_POST['csrf'] : '')) {
    keluarSesi();
    header('Location: login.php?keluar=1');
    exit;
}

header('Location: ' . AUTH_HALAMAN_UTAMA);
exit;
