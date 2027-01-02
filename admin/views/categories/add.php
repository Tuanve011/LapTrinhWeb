  <?php require_once 'admin/views/partials/header.php';
  require_once 'models/CategoryModel.php';
  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Thêm danh mục (#category-form) ---------- -->
<section data-page="category-form" data-title="Thêm danh mục - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Thêm danh mục</h1>
                    <p class="text-muted small mb-0">Tạo danh mục sản phẩm mới</p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-secondary" href="/admin/categories"><i class="bi bi-arrow-left me-1"></i>Quay lại danh sách</a>
                </div>
            </div>

            <form method="post">
                <div class="card border-0 shadow-sm rounded-4 col-lg-8">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="category-add-cat_name" class="form-label">Tên danh mục</label>
                                <input type="text" class="form-control" id="category-add-cat_name" name="cat_name" required maxlength="100" placeholder="Ví dụ: V-Pop">
                            </div>
                            <div class="col-12">
                                <label for="category-add-slug" class="form-label">Đường dẫn (slug)</label>
                                <input type="text" class="form-control" id="category-add-slug" name="slug" required maxlength="255" placeholder="Ví dụ: v-pop">
                            </div>
                            <div class="col-12">
                                <label for="category-add-status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="category-add-status" name="status">
                                    <option value="1" selected>Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Lưu</button>
                    <a href="/admin/categories" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>