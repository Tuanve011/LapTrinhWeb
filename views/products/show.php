  <?php
require 'views/partial/header.php';
require_once 'models/ProductModel.php';
$productModel = new ProductModel();
$product = $productModel->getSlug($slug);
?>

    <!-- Nội dung chính -->
    <main class="container my-4">
        <div class="bg-white rounded shadow-sm p-4">
            <div class="row g-4">

                <div class="col-md-6">
                    <img src="<?php echo htmlspecialchars(PATH_TO_IMAGES . $product['image'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="col-md-6">
                    <p class="small text-muted mb-1"><i class="bi bi-upc-scan me-1"></i>Mã sản phẩm: <strong><?= htmlspecialchars($product['product_id'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <h2 class="display-6 fw-bold"><?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="text-danger fs-3 fw-bold my-3"><i class="bi bi-tag-fill me-2"></i><?= htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?>đ</p>

                    <h3 class="h6 fw-bold"><i class="bi bi-card-text me-1"></i>Mô tả sản phẩm</h3>
                    <p class="small text-muted"><i class="bi bi-disc me-1"></i><?= htmlspecialchars($product['detail'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="small text-muted"></p>

                    <div class="mt-4">
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ</a>
                        <a href="#" class="btn btn-primary"><i class="bi bi-bag-check me-1"></i>Mua ngay</a>
                        <a href="index.html" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Quay lại</a>
                    </div>
                </div>

            </div>
        </div>
    </main>
     <?php require 'views/partial/footer.php'; ?>