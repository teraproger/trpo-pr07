<h1>Каталог</h1>

<?php if (empty($items)): ?>
    <p class="empty">Товаров пока нет.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="price"><?= (int) $item['price'] ?> ₽</p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
