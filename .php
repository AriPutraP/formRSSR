<?php
/**
 * Pembuat baris pengguna untuk users.php. Hanya bisa dijalankan dari terminal:
 *     php buat_hash.php
 */
if (php_sapi_name() !== 'cli') {
    http_response_code(404);
    exit;
}

function tanya($label, $sembunyi = false) {
    echo $label;
    if ($sembunyi && DIRECTORY_SEPARATOR === '/') {
        system('stty -echo');
        $v = trim(fgets(STDIN));
        system('stty echo');
        echo "\n";
        return $v;
    }
    return trim(fgets(STDIN));
}

$username = strtolower(tanya('Username (huruf kecil): '));
$nama     = tanya('Nama tampilan: ');
$pass1    = tanya('Password: ', true);
$pass2    = tanya('Ulangi password: ', true);

if ($username === '' || $pass1 === '') {
    fwrite(STDERR, "Username dan password tidak boleh kosong.\n");
    exit(1);
}
if ($pass1 !== $pass2) {
    fwrite(STDERR, "Password tidak sama.\n");
    exit(1);
}
if (strlen($pass1) < 8) {
    fwrite(STDERR, "Password minimal 8 karakter.\n");
    exit(1);
}

$hash = password_hash($pass1, PASSWORD_DEFAULT);

echo "\nTempel baris ini ke dalam array di users.php:\n\n";
echo "    " . var_export($username, true) . " => ['nama' => " . var_export($nama !== '' ? $nama : $username, true) . ", 'hash' => " . var_export($hash, true) . "],\n\n";
