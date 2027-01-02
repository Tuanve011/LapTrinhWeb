  <?php require_once 'admin/views/partials/header.php';
  require_once 'lib/pagination.php';
  require_once 'models/UserModel.php';

    $userModel = new UserModel();
      $searchKey = trim($_GET['searchKey'] ?? '');
      $page = max(1, (int)($_GET['page'] ?? 1));
      $status = $_GET['status'] ?? '';

      $allUsers = $userModel->getAll();
      $filteredUsers = [];
      foreach ($allUsers as $u) {
          if (($u['trash'] ?? 0) != 0) continue;
          if ($searchKey != '' && stripos($u['full_name'], $searchKey) === false && stripos($u['email'], $searchKey) === false) continue;
          if ($status !== '' && $u['status'] != $status) continue;
          $filteredUsers[] = $u;
      }

    $totalItems  = count($filteredUsers);
    $totalPages  = max(1, (int)ceil($totalItems / LIMIT));
    $currentPage = min($page, $totalPages);
    $users       = array_slice($filteredUsers, ($currentPage - 1) * LIMIT, LIMIT);

$paginationHtml = pagination($currentPage, $totalPages);

  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Người dùng (#users) ---------- -->
<section data-page="users" data-title="Quản lý người dùng - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Quản lý người dùng</h1>
                    <p class="text-muted small mb-0">Danh sách tài khoản</p>
                </div>
            </div>

            <div class="card border shadow-sm rounded-3 mb-4">
                <div class="card-body p-3">
                    <form action="" method="GET" class="row g-2 align-items-center mb-3">
                        <div class="col-md">
                            <input type="text" name="searchKey" class="form-control"
                                   value="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Tìm họ tên hoặc email" aria-label="Từ khoá">
                        </div>
                        <div class="col-md">
                            <select name="status" class="form-select" aria-label="Trạng thái">
                                <option value="">Tất cả trạng thái</option>
                                <option value="1" <?php if ($status === '1') echo 'selected'; ?>>Hoạt động</option>
                                <option value="0" <?php if ($status === '0') echo 'selected'; ?>>Đã khóa</option>
                            </select>
                        </div>
                        <div class="col-md-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Lọc</button>
                            <a href="/admin/users" class="btn btn-secondary">Xoá lọc</a>
                        </div>
                    </form>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Họ tên</th><th scope="col">Email</th><th scope="col">Điện thoại</th><th scope="col">Vai trò</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                             <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo $u['user_id']; ?></td>
                                <td><?php echo $u['full_name']; ?></td>
                                <td><?php echo $u['email']; ?></td>
                                <td><?php echo $u['phone']; ?></td>
                                <td>
                                    <?php if ($u['role'] == 1): ?>
                                        <span class="badge text-bg-danger">Admin</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Khách hàng</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($u['status'] == 1): ?>
                                        <span class="badge text-bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-dark">Đã khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#users-lockModal" aria-label="Khóa"><i class="bi bi-lock"></i></button></td>
                            </tr>
                              <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <span class="text-muted small">Tổng cộng: <strong><?php echo count($users); ?></strong> người dùng</span>
                    <?php echo $paginationHtml; ?>
                </div>
            </div>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>

