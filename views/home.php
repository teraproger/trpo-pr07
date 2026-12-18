<h1><?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></h1>
<p class="tagline"><?= htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8') ?></p>

<section id="benefits">
    <h2>Преимущества</h2>
    <?php if (empty($benefits)): ?>
        <p class="empty">Список преимуществ пока пуст.</p>
    <?php else: ?>
        <ul class="benefits">
            <?php foreach ($benefits as $benefit): ?>
                <li><?= htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
