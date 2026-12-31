
<div class="list-group mt-3">
    <a href="/products" class="list-group-item list-group-item-action active">Thương hiệu</a>

    <?php foreach ($brands as $b): ?>
        <a href="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>products?brand=<?php echo htmlspecialchars($b['slug'], ENT_QUOTES, 'UTF-8'); ?>" class="list-group-item list-group-item-action">
            <?php echo htmlspecialchars($b['brand_name'], ENT_QUOTES, 'UTF-8'); ?>
        </a>
    <?php endforeach; ?>
</div>