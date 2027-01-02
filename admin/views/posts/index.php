  <?php require_once 'admin/views/partials/header.php';
  require_once 'lib/pagination.php';
  require_once 'models/PostModel.php';

    $postModel = new PostModel();
      $searchKey = trim($_GET['searchKey'] ?? '');
      $page = max(1, (int)($_GET['page'] ?? 1));
      $status = $_GET['status'] ?? '';

      $allPosts = $postModel->getAll();
      $filteredPosts = [];
      foreach ($allPosts as $post) {
          if (($post['trash'] ?? 0) != 0) continue;
          if ($searchKey != '' && stripos($post['title'], $searchKey) === false) continue;
          if ($status !== '' && $post['status'] != $status) continue;
          $filteredPosts[] = $post;
      }

    $totalItems  = count($filteredPosts);
    $totalPages  = max(1, (int)ceil($totalItems / LIMIT));
    $currentPage = min($page, $totalPages);
    $posts       = array_slice($filteredPosts, ($currentPage - 1) * LIMIT, LIMIT);

$paginationHtml = pagination($currentPage, $totalPages);

  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Bài viết (#posts) ---------- -->
<section data-page="posts" data-title="Quản lý bài viết - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Quản lý bài viết</h1>
                    <p class="text-muted small mb-0">Danh sách bài viết</p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-secondary" href="/admin/posts/trash"><i class="bi bi-trash me-1"></i>Thùng rác</a>
                    <a class="btn btn-primary" href="/admin/posts/add"><i class="bi bi-plus-lg me-1"></i>Thêm bài viết</a>
                </div>
            </div>

            <div class="card border shadow-sm rounded-3 mb-4">
                <div class="card-body p-3">
                    <form action="" method="GET" class="row g-2 align-items-center mb-3">
                        <div class="col-md">
                            <input type="text" name="searchKey" class="form-control"
                                   value="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Tìm tiêu đề bài viết" aria-label="Từ khoá">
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
                            <a href="/admin/posts" class="btn btn-secondary">Xoá lọc</a>
                        </div>
                    </form>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tiêu đề</th><th scope="col">Loại</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                             <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?php echo $post['post_id']; ?></td>
                                <td><?php echo $post['title']; ?></td>
                                <td><?php echo $post['type']; ?></td>
                                <td>
                                    <?php if ($post['status'] == 1): ?>
                                        <span class="badge text-bg-success">Hiển thị</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td><a class="btn btn-sm btn-outline-primary me-1" href="/admin/posts/add" aria-label="Thêm bài viết" title="Thêm bài viết"><i class="bi bi-plus-lg"></i></a>
                                <a class="btn btn-sm btn-outline-dark me-1" href="/admin/posts/edit?id=<?php echo $post['post_id']; ?>" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                              <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <span class="text-muted small">Tổng cộng: <strong><?php echo count($posts); ?></strong> bài viết</span>
                    <?php echo $paginationHtml; ?>
                </div>
            </div>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>

