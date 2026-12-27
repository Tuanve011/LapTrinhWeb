<section class="container mb-4">
    <h2 class="h4 mb-3"><?php echo $c['cat_name']; ?></h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <?php foreach ($productsByCategory as $p): ?>
            <div class="col">
                <div class="card h-100">
                    <img src="<?php echo PATH_TO_IMAGES . $p['image']; ?>" class="card-img-top" alt="<?php echo $p['product_name']; ?>">
                    <div class="card-body d-flex flex-column">
                        <h3 class="card-title fs-6"><?php echo $p['product_name']; ?></h3>
                        <p class="card-text small text-muted"><i class="bi bi-music-note-beamed me-1"></i><?php echo $p['detail']; ?></p>
                        <p class="text-danger fw-bold mt-auto"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</p>
                        <a href="/products/<?php echo $p['slug']; ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye me-1"></i>Xem chi tiết</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>