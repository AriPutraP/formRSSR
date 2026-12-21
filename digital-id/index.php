<?php
session_start();

if (!isset($_SESSION['digital_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$digitalId = $_SESSION['digital_id'];
$payload   = $digitalId['payload'];
$signature = $digitalId['signature'];
$qrData    = $digitalId['qr_data'];

$qrLibPath = __DIR__ . '/phpqrcode/qrlib.php';
$qrSrc     = '';

if (file_exists($qrLibPath)) {
    require_once $qrLibPath;
    ob_start();
    QRcode::png($qrData, null, QR_ECLEVEL_M, 5, 2);
    $qrImageBinary = ob_get_clean();
    $qrSrc = 'data:image/png;base64,' . base64_encode($qrImageBinary);
} else {
    $qrSrc = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($qrData);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Identitas Digital Statis</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0 0 32px; }
        .container { background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); max-width: 520px; width: calc(100% - 48px); margin: 0 auto; box-sizing: border-box; }
        h1 { margin: 0 0 20px; font-size: 22px; color: #111827; border-bottom: 1px solid #e5e7eb; padding-bottom: 14px; }
        .qr-box { text-align: center; background: #f9fafb; padding: 20px; border-radius: 10px; border: 1px dashed #d1d5db; margin-bottom: 20px; }
        .qr-box img { width: 220px; height: 220px; }
        .meta { font-size: 14px; line-height: 1.6; color: #374151; }
        .sig { word-break: break-all; font-family: monospace; font-size: 12px; background: #f3f4f6; padding: 10px; border-radius: 6px; margin-top: 6px; }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/navbar.php'; ?>

<div class="container">
    <h1>Halo, <?= htmlspecialchars($payload['nama'], ENT_QUOTES, 'UTF-8') ?></h1>

    <div class="qr-box">
        <img src="<?= htmlspecialchars($qrSrc, ENT_QUOTES, 'UTF-8') ?>" alt="QR Code Tanda Tangan Statis">
        <p style="font-size: 13px; color: #6b7280; margin: 10px 0 0;">QR Code Tanda Tangan Digital Statis (<?= htmlspecialchars($payload['signer_id'], ENT_QUOTES, 'UTF-8') ?>)</p>
    </div>

    <div class="meta">
        <div><strong>Signer ID:</strong> <?= htmlspecialchars($payload['signer_id'], ENT_QUOTES, 'UTF-8') ?></div>
        <div><strong>NIK:</strong> <?= htmlspecialchars($payload['nik'], ENT_QUOTES, 'UTF-8') ?></div>
        <div><strong>Jabatan:</strong> <?= htmlspecialchars($payload['jabatan'], ENT_QUOTES, 'UTF-8') ?></div>
        <div><strong>Unit:</strong> <?= htmlspecialchars($payload['unit'], ENT_QUOTES, 'UTF-8') ?></div>
        <div style="margin-top: 10px;">
            <strong>Tanda Tangan Statis (HMAC-SHA256):</strong>
            <div class="sig"><?= htmlspecialchars($signature, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>
</div>
</body>
</html>