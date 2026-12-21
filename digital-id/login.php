<?php
session_start();

if (isset($_SESSION['digital_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$secretKey = 'KUNCI-RAHASIA-TANDA-TANGAN-STATIS-2026';
$historyPath = __DIR__ . '/riwayat_identitas.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $jsonPath = __DIR__ . '/akun.json';
    $accounts = file_exists($jsonPath) ? json_decode(file_get_contents($jsonPath), true) : [];

    $matchedUser = null;
    foreach ($accounts as $acc) {
        if ($acc['username'] === $username && $acc['password'] === $password) {
            $matchedUser = $acc;
            break;
        }
    }

    if ($matchedUser) {
        $signerId = $matchedUser['signer_id'] ?? ('SIG-' . strtoupper($matchedUser['username']));

        // Payload statis: 1 akun = 1 data identitas & 1 tanda tangan tetap
        $payload = [
            'signer_id' => $signerId,
            'username'  => $matchedUser['username'],
            'nama'      => $matchedUser['nama'],
            'nik'       => $matchedUser['nik'],
            'jabatan'   => $matchedUser['jabatan'],
            'unit'      => $matchedUser['unit'],
        ];

        // Urutkan key agar urutan JSON selalu konsisten
        ksort($payload);
        $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE);

        // Tanda tangan digital statis HMAC-SHA256
        $signature = hash_hmac('sha256', $payloadJson, $secretKey);

        $_SESSION['digital_id'] = [
            'payload'   => $payload,
            'raw_json'  => $payloadJson,
            'signature' => $signature,
            'qr_data'   => json_encode([
                'type'      => 'STATIC_DIGITAL_SIGNATURE',
                'signer_id' => $signerId,
                'data'      => $payload,
                'signature' => $signature,
            ], JSON_UNESCAPED_UNICODE),
        ];

        // Catat log login ke riwayat_identitas.json (signature tetap sama untuk akun ini)
        $historyEntry = [
            'signer_id'    => $signerId,
            'username'     => $payload['username'],
            'logged_in_at' => date('c'),
            'ip_address'   => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent'   => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'payload'      => $payload,
            'signature'    => $signature,
        ];

        $historyList = [];
        if (file_exists($historyPath)) {
            $decodedHistory = json_decode(file_get_contents($historyPath), true);
            if (is_array($decodedHistory)) {
                $historyList = $decodedHistory;
            }
        }

        $historyList[] = $historyEntry;
        file_put_contents(
            $historyPath,
            json_encode($historyList, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Identitas Digital Statis</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); width: 100%; max-width: 360px; }
        h2 { margin-top: 0; font-size: 20px; }
        label { display: block; margin-top: 12px; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; margin-top: 18px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; }
        button:hover { background: #1d4ed8; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 14px; }
        .hint { margin-top: 16px; font-size: 12px; color: #666; background: #f9fafb; padding: 10px; border-radius: 6px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login Identitas Digital</h2>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>

    <div class="hint">
        Akun dummy: <strong>budi</strong> / <strong>123</strong> atau <strong>sari</strong> / <strong>456</strong>
    </div>
</div>
</body>
</html>