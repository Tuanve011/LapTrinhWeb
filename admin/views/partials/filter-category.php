<?php
$category = $_GET['category'] ?? '';
$brand = $_GET['brand'] ?? '';
$price = $_GET['price'] ?? '';
$searchKey = $_GET['searchKey'] ?? '';
$status = $_GET['status'] ?? '';
?>
<form action="" method="GET" class="row g-2 align-items-center mb-3">
    <div class="col-md">
        <select name="category" class="form-select" aria-label="Thể loại">
            <option value="">Tất cả thể loại</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo htmlspecialchars($c['slug'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ($c['slug'] == $category) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($c['cat_name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
       <div class="col-md">
        <select name="brand" class="form-select" aria-label="Thương hiệu">
            <option value="">Tất cả thương hiệu</option>
            <?php foreach ($brands as $b): ?>
                <option value="<?php echo htmlspecialchars($b['slug'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ($b['slug'] == $brand) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($b['brand_name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>



    <div class="col-md">
        <select name="price" class="form-select" aria-label="Mức giá">
            <option value="">Tất cả mức giá</option>
            <option value="0-199999" <?php if ($price === '0-199999') echo 'selected'; ?>>Dưới 200.000đ</option>
            <option value="200000-249999" <?php if ($price === '200000-249999') echo 'selected'; ?>>200.000đ đến dưới 250.000đ</option>
            <option value="250000-99999999" <?php if ($price === '250000-99999999') echo 'selected'; ?>>Từ 250.000đ</option>
        </select>
    </div>

    <div class="col-md">
        <input type="text" name="searchKey" class="form-control"
               value="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
               placeholder="Tìm tên đĩa" aria-label="Từ khoá">
    </div>
    
    <div class="col-md">
        <select name="status" class="form-select" aria-label="Trạng thái">
            <option value="">Tất cả trạng thái</option>
            <option value="1">Hiển thị</option>
            <?php echo (("1"==($_GET['status'] ?? '')) ? 'selected' : ''); ?>
            <option value="0">Ẩn</option>
             <?php echo (("0"==($_GET['status'] ?? '')) ? 'selected' : ''); ?>
        </select>
    </div>
    

    <div class="col-md-auto d-flex gap-2">
        <button type="submit" class="btn btn-primary">Lọc</button>
        <a href="/admin/products" class="btn btn-secondary">Xoá lọc</a>
    </div>
</form>
