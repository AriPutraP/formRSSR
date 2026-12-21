<?php
/**
 * db.php - koneksi database bersama untuk halaman cetak.
 * Kredensial dibaca dari config aplikasi utama (tidak ditulis di sini).
 *
 * Pemakaian:
 *     require_once __DIR__ . '/db.php';
 *     $db = dbBuka($err);   // $db = objek mysqli, atau null jika gagal ($err berisi pesan)
 */

define('DB_CONFIG_PATH', '/var/www/html/production/webapps/webservice/config/autoload/local.php');
define('DB_NAMA_DEFAULT', 'pendaftaran');

function dbKumpulkanKredensial($node, &$hasil) {
    if (!is_array($node)) return;
    if (isset($node['username']) && array_key_exists('password', $node)) {
        $hasil[] = $node;
    }
    foreach ($node as $v) {
        dbKumpulkanKredensial($v, $hasil);
    }
}

function dbBuka(&$error) {
    $error = '';
    try {
        if (!is_readable(DB_CONFIG_PATH)) {
            throw new Exception('File config tidak bisa dibaca oleh PHP: ' . DB_CONFIG_PATH);
        }
        $cfg = include DB_CONFIG_PATH;
        if (!is_array($cfg)) {
            throw new Exception('Isi file config tidak berupa array.');
        }
        $kandidat = [];
        dbKumpulkanKredensial($cfg, $kandidat);
        if (empty($kandidat)) {
            throw new Exception('Kredensial database tidak ditemukan di file config (struktur berbeda).');
        }
        $dipilih = $kandidat[0];
        foreach ($kandidat as $k) {
            if (isset($k['database']) && $k['database'] === DB_NAMA_DEFAULT) {
                $dipilih = $k;
                break;
            }
        }
        $host = isset($dipilih['hostname']) ? $dipilih['hostname'] : (isset($dipilih['host']) ? $dipilih['host'] : 'localhost');
        $port = !empty($dipilih['port']) ? (int)$dipilih['port'] : 3306;
        $mysqli = @new mysqli($host, $dipilih['username'], $dipilih['password'], DB_NAMA_DEFAULT, $port);
        if ($mysqli->connect_errno) {
            $error = 'Koneksi database gagal: ' . $mysqli->connect_error;
            return null;
        }
        return $mysqli;
    } catch (Throwable $e) {
        $error = 'Gagal membaca konfigurasi database: ' . $e->getMessage();
        return null;
    }
}
