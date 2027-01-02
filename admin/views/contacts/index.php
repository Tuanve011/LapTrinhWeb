  <?php require_once 'admin/views/partials/header.php';
  require_once 'lib/pagination.php';
  require_once 'models/ContactModel.php';

    $contactModel = new ContactModel();
      $searchKey = trim($_GET['searchKey'] ?? '');
      $page = max(1, (int)($_GET['page'] ?? 1));
      $status = $_GET['status'] ?? '';

      $allContacts = $contactModel->getAll();
      $filteredContacts = [];
      foreach ($allContacts as $ct) {
          if ($searchKey != '' && stripos($ct['name'], $searchKey) === false && stripos($ct['email'], $searchKey) === false && stripos($ct['subject'] ?? '', $searchKey) === false) continue;
          if ($status !== '' && $ct['status'] != $status) continue;
          $filteredContacts[] = $ct;
      }

    $totalItems  = count($filteredContacts);
    $totalPages  = max(1, (int)ceil($totalItems / LIMIT));
    $currentPage = min($page, $totalPages);
    $contacts    = array_slice($filteredContacts, ($currentPage - 1) * LIMIT, LIMIT);

$paginationHtml = pagination($currentPage, $totalPages);

  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Liên hệ (#contacts) ---------- -->
<section data-page="contacts" data-title="Quản lý liên hệ - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Quản lý liên hệ</h1>
                    <p class="text-muted small mb-0">Danh sách tin nhắn liên hệ</p>
                </div>
            </div>

            <div class="card border shadow-sm rounded-3 mb-4">
                <div class="card-body p-3">
                    <form action="" method="GET" class="row g-2 align-items-center mb-3">
                        <div class="col-md">
                            <input type="text" name="searchKey" class="form-control"
                                   value="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Tìm họ tên, email hoặc chủ đề" aria-label="Từ khoá">
                        </div>
                        <div class="col-md">
                            <select name="status" class="form-select" aria-label="Trạng thái">
                                <option value="">Tất cả trạng thái</option>
                                <option value="1" <?php if ($status === '1') echo 'selected'; ?>>Đã đọc</option>
                                <option value="0" <?php if ($status === '0') echo 'selected'; ?>>Chưa đọc</option>
                            </select>
                        </div>
                        <div class="col-md-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Lọc</button>
                            <a href="/admin/contacts" class="btn btn-secondary">Xoá lọc</a>
                        </div>
                    </form>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Họ tên</th><th scope="col">Email</th><th scope="col">Chủ đề</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                             <?php foreach ($contacts as $ct): ?>
                            <tr>
                                <td><?php echo $ct['contact_id']; ?></td>
                                <td><?php echo $ct['name']; ?></td>
                                <td><?php echo $ct['email']; ?></td>
                                <td><?php echo $ct['subject']; ?></td>
                                <td>
                                    <?php if ($ct['status'] == 1): ?>
                                        <span class="badge text-bg-secondary">Đã đọc</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-warning">Chưa đọc</span>
                                    <?php endif; ?>
                                </td>
                                <td><button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#contacts-messageModal"><i class="bi bi-envelope-open me-1"></i>Đọc</button></td>
                            </tr>
                              <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <span class="text-muted small">Tổng cộng: <strong><?php echo count($contacts); ?></strong> liên hệ</span>
                    <?php echo $paginationHtml; ?>
                </div>
            </div>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>

