<?php require 'views/partial/header.php';
      require 'models/ProductModel.php';
      $productModel = new ProductModel();

      $categorySlug = $_GET['category'] ?? '';
      $brandSlug = $_GET['brand'] ?? '';
      $price = $_GET['price'] ?? '';
      $searchKey = trim($_GET['searchKey'] ?? '');
      $page = $_GET['page'] ?? 1;
      $minPrice = $maxPrice = '';
      if ($price != '') {
          $priceRange = explode('-', $price);
          $minPrice = $priceRange[0];
          $maxPrice = $priceRange[1] ?? '';
      }
    $page = $_GET['page'] ?? '';
    $result = $productModel->filter($categorySlug, $brandSlug, $minPrice, $maxPrice, $searchKey, $page);
    $products    = $result['products'];
    $currentPage = $result['currentPage'];
    $totalPages  = $result['totalPages'];
    require_once 'lib/pagination.php';
// Giữ đúng tên tham số GET (price, searchKey) khớp với form lọc để không mất điều kiện khi chuyển trang
$paginationHtml = pagination($currentPage, $totalPages, [
    'category'  => $categorySlug,
    'brand'     => $brandSlug,
    'price'     => $price,
    'searchKey' => $searchKey
]);
     require_once 'models/CategoryModel.php';
     $categoryModel = new CategoryModel();
     $categories = $categoryModel->getActive();
     require_once 'models/BrandModel.php';
     $brandModel = new BrandModel();
     $brands = $brandModel->getActive();
 ?>

<!-- Nội dung chính -->
    <main class="container my-4">
        <div class="row">

            <!-- Danh mục -->
            <aside class="col-md-3 mb-4">
            <?php require 'views/partial/category-menu.php'; 
            require 'views/partial/brand-menu.php'; ?>
            </aside>

            <!-- Danh sách sản phẩm -->
            <section class="col-md-9">
                <h2 class="h4 mb-3">Danh sách sản phẩm</h2>
                 <?php require 'views/partial/filter.php';  ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                <?php foreach($products as $p): ?>
                    <div class="col">
                        <div class="card h-100">
                          <img src="<?php echo htmlspecialchars(PATH_TO_IMAGES . $p['image'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['product_name'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fs-6"><?php echo htmlspecialchars($p['product_name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                <p class="card-text small text-muted"><i class="bi bi-music-note-beamed me-1"></i><?php echo htmlspecialchars($p['detail'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <p class="text-danger fw-bold mt-auto"><?php echo htmlspecialchars($p['price'], ENT_QUOTES, 'UTF-8'); ?>đ</p>
                                <a href="/products/<?php echo htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye me-1"></i>Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

     



                </div>
                
                <?php echo $paginationHtml; ?>
               
            </section>
        </div>
    </main>
<?php require 'views/partial/footer.php'; 

?>
