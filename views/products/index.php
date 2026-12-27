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
$paginationHtml = pagination($currentPage, $totalPages, [
    'category' => $categorySlug,
    'brand'    => $brandSlug,
    'minPrice' => $minPrice,
    'maxPrice' => $maxPrice,
    'search'   => $searchKey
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
                          <img src="<?php echo PATH_TO_IMAGES . $p['image']; ?>" class="card-img-top" alt="<?php echo ($p['product_name']); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fs-6"><?php echo ($p['product_name']); ?></h5>
                                <p class="card-text small text-muted"><?php echo ($p['detail']); ?></p>
                                <p class="card-text small text-muted"><i class="bi bi-music-note-beamed me-1"></i><?php echo ($p['detail']); ?></p>
                                <p class="text-danger fw-bold mt-auto"><?php echo ($p['price']); ?>đ</p>
                                <a href="/products/dia-v-pop-vol-1" class="btn btn-primary btn-sm">Xem chi tiết</a>
                                <a href="/products/dia-v-pop-vol-1" class="btn btn-primary btn-sm"><i class="bi bi-eye me-1"></i>Xem chi tiết</a>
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
