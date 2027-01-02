  <?php require_once 'admin/views/partials/header.php';
  require_once 'lib/pagination.php';
  require_once 'models/CategoryModel.php';
    $categoryModel = new CategoryModel();
      $searchKey = trim($_GET['searchKey'] ?? '');
      $page = $_GET['page'] ?? 1;
      $status = $_GET['status'] ?? '';

    $result = $categoryModel->adminfiltercategory($searchKey, $page, $status, 1);
    $categories      = $result['categories'] ?? [];
    $currentPage     = $result['currentPage'] ?? 1;
    $totalPages      = $result['totalPages'] ?? 1;
    $totalCategories = $result['totalCategories'] ?? count($categories);
    $paginationHtml  = pagination($currentPage, $totalPages, [
        'searchKey' => $searchKey,
        'status'    => $status
    ]);
  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Thùng rác - Danh mục (#categories-trash) ---------- -->
<section data-page="categories-trash" data-title="Thùng rác - Danh mục - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Thùng rác - Danh mục</h1>
                    <p class="text-muted small mb-0">Danh sách danh mục đã xóa</p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-secondary" href="/admin/categories"><i class="bi bi-arrow-left me-1"></i>Quay lại danh sách</a>
                </div>
            </div>

            <div class="card border shadow-sm rounded-3 mb-4">
                <div class="card-body p-3">
                    <form action="" method="GET" class="row g-2 align-items-center mb-3">
                        <div class="col-md">
                            <input type="text" name="searchKey" class="form-control"
                                   value="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Tìm tên danh mục đã xóa" aria-label="Từ khoá">
                        </div>
                        <div class="col-md">
                            <select name="status" class="form-select" aria-label="Trạng thái">
                                <option value="">Tất cả trạng thái</option>
                                <option value="1" <?php if ($status === '1') echo 'selected'; ?>>Hiển thị</option>
                                <option value="0" <?php if ($status === '0') echo 'selected'; ?>>Ẩn</option>
                            </select>
                        </div>
                        <div class="col-md-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Lọc</button>
                            <a href="/admin/categories/trash" class="btn btn-secondary">Xoá lọc</a>
                        </div>
                    </form>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tên danh mục</th><th scope="col">Slug</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Thùng rác trống.</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?php echo $c['cat_id']; ?></td>
                                <td><?php echo $c['cat_name']; ?></td>
                                <td><?php echo $c['slug']; ?></td>
                                <td>
                                    <?php if ($c['status'] == 1): ?>
                                        <span class="badge text-bg-success">Hiển thị</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td><button type="button" class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" data-bs-target="#categories-trash-restoreModal"><i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-trash-deleteModal"><i class="bi bi-x-lg me-1"></i>Xóa vĩnh viễn</button></td>
                            </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <span class="text-muted small">Tổng cộng: <strong><?php echo $totalCategories; ?></strong> danh mục</span>
                    <?php echo $paginationHtml; ?>
                </div>
            </div>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>
