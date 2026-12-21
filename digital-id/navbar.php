<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$navPayload  = $_SESSION['digital_id']['payload'] ?? null;
?>
<style>
    .top-navbar {
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        padding: 12px 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .top-navbar-inner {
        max-width: 980px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .brand-group {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .brand-title {
        font-weight: bold;
        font-size: 16px;
        color: #111827;
        text-decoration: none;
    }
    .nav-links {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .nav-links a {
        text-decoration: none;
        font-size: 14px;
        color: #374151;
        padding: 6px 10px;
        border-radius: 6px;
    }
    .nav-links a:hover {
        background: #f3f4f6;
        color: #111827;
    }
    .nav-links a.active {
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: bold;
    }
    .nav-right {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 13px;
        color: #4b5563;
    }
    .logout-link {
        text-decoration: none;
        color: #dc2626;
        font-weight: bold;
        font-size: 14px;
    }
    .logout-link:hover {
        text-decoration: underline;
    }
</style>

<nav class="top-navbar">
    <div class="top-navbar-inner">
        <div class="brand-group">
            <a class="brand-title" href="index.php">E-Identitas &amp; Surat</a>
            <div class="nav-links">
                <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Identitas Saya</a>
                <a href="surat.php" class="<?= $currentPage === 'surat.php' ? 'active' : '' ?>">Buat Surat</a>
            </div>
        </div>

        <div class="nav-right">
            <?php if (is_array($navPayload)): ?>
                <span>
                    <strong><?= htmlspecialchars((string) ($navPayload['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                    (<?= htmlspecialchars((string) ($navPayload['jabatan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)
                </span>
                <a class="logout-link" href="index.php?logout=1">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>