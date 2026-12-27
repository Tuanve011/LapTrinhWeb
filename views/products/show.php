  <?php
require 'views/partial/header.php';
require_once 'models/ProductModel.php';
$productModel = new ProductModel();
$product = $productModel->getSlug($slug);
print_r($product); 
?>

    <!-- Nội dung chính -->
    <main class="container my-4">
        <div class="bg-white rounded shadow-sm p-4">
            <div class="row g-4">

                <div class="col-md-6">
                    <img src="<?php echo PATH_TO_IMAGES . $product['image']; ?>" class="img-fluid rounded" alt="<?= $product['product_name'] ?>">
                </div>

                <div class="col-md-6">
                    <p class="small text-muted mb-1"><i class="bi bi-upc-scan me-1"></i>Mã sản phẩm: <strong><?= $product['product_id'] ?></strong></p>
                    <h2 class="display-6 fw-bold"><?= $product['product_name'] ?></h2>
                    <p class="text-danger fs-3 fw-bold my-3"><i class="bi bi-tag-fill me-2"></i><?= $product['price'] ?>đ</p>

                    <h3 class="h6 fw-bold"><i class="bi bi-card-text me-1"></i>Mô tả sản phẩm</h3>
                    <p class="small text-muted"><i class="bi bi-disc me-1"></i><?= $product['detail'] ?></p>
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