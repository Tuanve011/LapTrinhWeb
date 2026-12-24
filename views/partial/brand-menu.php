
<div class="list-group mt-3">
    <a href="/products" class="list-group-item list-group-item-action active">Thương hiệu</a>

    <?php foreach ($brands as $b): ?>
        <a href="<?php echo BASE_URL ?>products?brand=<?php echo $b['slug']; ?>" class="list-group-item list-group-item-action">
            <?php echo $b['brand_name']; ?>
        </a>
    <?php endforeach; ?>
</div>