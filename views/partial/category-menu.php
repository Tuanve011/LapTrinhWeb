<div class="list-group">
    <a href="/products" class="list-group-item list-group-item-action active">Thể loại</a>

    <?php foreach ($categories as $c): ?>
        <a href="/products?category=<?php echo htmlspecialchars($c['slug'], ENT_QUOTES, 'UTF-8'); ?>" class="list-group-item list-group-item-action">
            <?php echo htmlspecialchars($c['cat_name'], ENT_QUOTES, 'UTF-8'); ?>
        </a>
    <?php endforeach; ?>
</div>