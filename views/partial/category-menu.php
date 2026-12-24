<div class="list-group">
    <a href="/products" class="list-group-item list-group-item-action active">Thể loại</a>

    <?php foreach ($categories as $c): ?>
        <a href="/products?category=<?php echo $c['slug']; ?>" class="list-group-item list-group-item-action">
            <?php echo $c['cat_name']; ?>
        </a>
    <?php endforeach; ?>
</div>