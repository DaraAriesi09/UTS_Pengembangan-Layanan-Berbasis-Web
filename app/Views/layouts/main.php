<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Sushi Fresh Market') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/style.css">
</head>
<body>

<div class="wrapper">

    <!-- HEADER -->
    <div class="header">
        🍣 Sushi Fresh Market 🍣
    </div>

    <!-- NAVIGASI -->
    <nav class="navbar">
        <a href="<?= $baseUrl ?>/">Beranda</a>
        <a href="<?= $baseUrl ?>/menu">Menu Sushi</a>
        <a href="<?= $baseUrl ?>/cart">🛒 Keranjang</a>
        <?php if (!empty($_SESSION['login'])): ?>
            <a href="<?= $baseUrl ?>/logout">Logout (<?= htmlspecialchars($_SESSION['user'] ?? '') ?>)</a>
        <?php else: ?>
            <a href="<?= $baseUrl ?>/login">Login</a>
        <?php endif; ?>
    </nav>

    <!-- KONTEN -->
    <div class="content-wrap">
        <?= $content ?>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2025 Sushi Fresh Market
    </div>

</div>

</body>
</html>
