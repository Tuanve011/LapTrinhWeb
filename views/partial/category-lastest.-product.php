<section class="container mb-4">
    <h2 class="h4 mb-3"><?php echo htmlspecialchars($c['cat_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <?php foreach ($productsByCategory as $p): ?>
            <div class="col">
                <div class="card h-100">
                    <img src="<?php echo htmlspecialchars(PATH_TO_IMAGES . $p['image'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['product_name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="card-body d-flex flex-column">
                        <h3 class="card-title fs-6"><?php echo htmlspecialchars($p['product_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="card-text small text-muted"><i class="bi bi-music-note-beamed me-1"></i><?php echo htmlspecialchars($p['detail'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="text-danger fw-bold mt-auto"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</p>
                        <a href="/products/<?php echo htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye me-1"></i>Xem chi tiết</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>