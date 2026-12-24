<?php 
require 'views/partial/header.php';
require 'models/ProductModel.php';
$productModel = new ProductModel();
$products = $productModel->getLatest();
require_once 'models/CategoryModel.php';
$categoryModel = new CategoryModel();
$categories = $categoryModel->getActive();
?>
<?php require_once 'views/partial/header.php'; ?>
<?php require_once 'views/partial/lastest-product.php'; ?>
<?php foreach ($categories as $c) { ?>
    <?php
        $cat_name=$c['cat_name'];
        $productsByCategory = $productModel->getCategoryLastest($c['cat_id']);
        require "views/partial/category-lastest.-product.php"
    ?>
<?php } ?>
    
<?php require_once 'views/partial/footer.php'; ?>

