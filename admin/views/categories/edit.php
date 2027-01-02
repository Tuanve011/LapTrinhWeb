  <?php require_once 'admin/views/partials/header.php';
  require_once 'models/CategoryModel.php';
    $categoryModel = new CategoryModel();
    $id = $_GET['id'] ?? 0;
    $category = $categoryModel->getById($id);
  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Sửa danh mục (#category-form) ---------- -->
<section data-page="category-form" data-title="Sửa danh mục - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Sửa danh mục</h1>
                    <p class="text-muted small mb-0">Cập nhật thông tin danh mục</p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-secondary" href="/admin/categories"><i class="bi bi-arrow-left me-1"></i>Quay lại danh sách</a>
                </div>
            </div>

            <?php if (!$category): ?>
                <div class="alert alert-warning">
                    Không tìm thấy danh mục. <a href="/admin/categories" class="alert-link">Quay lại danh sách</a>
                </div>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="cat_id" value="<?php echo $category['cat_id']; ?>">
                    <div class="card border-0 shadow-sm rounded-4 col-lg-8">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="category-edit-cat_name" class="form-label">Tên danh mục</label>
                                    <input type="text" class="form-control" id="category-edit-cat_name" name="cat_name"
                                           value="<?php echo htmlspecialchars($category['cat_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                           required maxlength="100">
                                </div>
                                <div class="col-12">
                                    <label for="category-edit-slug" class="form-label">Đường dẫn (slug)</label>
                                    <input type="text" class="form-control" id="category-edit-slug" name="slug"
                                           value="<?php echo htmlspecialchars($category['slug'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                           required maxlength="255">
                                </div>
                                <div class="col-12">
                                    <label for="category-edit-status" class="form-label">Trạng thái</label>
                                    <select class="form-select" id="category-edit-status" name="status">
                                        <option value="1" <?php if (($category['status'] ?? 1) == 1) echo 'selected'; ?>>Hiển thị</option>
                                        <option value="0" <?php if (($category['status'] ?? 1) == 0) echo 'selected'; ?>>Ẩn</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Cập nhật</button>
                        <a href="/admin/categories" class="btn btn-outline-secondary">Quay lại</a>
                    </div>
                </form>
            <?php endif; ?>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>
