<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <img class="logo" src="/assets/shop-logo.svg" alt="Логотип магазина">
        <span class="store-name"><?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></span>
        <nav>
            <a href="/">Главная</a>
            <a href="/catalog">Каталог</a>
            <a href="/about">О магазине</a>
        </nav>
    </header>

    <main class="main">
        <?= $content ?>
    </main>

    <footer class="footer">
        &copy; <?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?>
    </footer>
</body>
</html>
