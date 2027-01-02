  <?php require_once 'admin/views/partials/header.php';
  require_once 'lib/pagination.php';
  require_once 'models/OrderModel.php';

    $orderModel = new OrderModel();
      $searchKey = trim($_GET['searchKey'] ?? '');
      $page = max(1, (int)($_GET['page'] ?? 1));
      $status = $_GET['status'] ?? '';

      $allOrders = $orderModel->getAll();
      $filteredOrders = [];
      foreach ($allOrders as $o) {
          if ($searchKey != '' && stripos($o['receiver_name'], $searchKey) === false && stripos($o['phone'], $searchKey) === false) continue;
          if ($status !== '' && $o['order_status'] != $status) continue;
          $filteredOrders[] = $o;
      }

    $totalItems  = count($filteredOrders);
    $totalPages  = max(1, (int)ceil($totalItems / LIMIT));
    $currentPage = min($page, $totalPages);
    $orders      = array_slice($filteredOrders, ($currentPage - 1) * LIMIT, LIMIT);

$paginationHtml = pagination($currentPage, $totalPages);

  ?>

  <?php require_once 'admin/views/partials/menu.php'; ?>
  <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Đơn hàng (#orders) ---------- -->
<section data-page="orders" data-title="Quản lý đơn hàng - VE MUSIC Admin">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-semibold mb-1">Quản lý đơn hàng</h1>
                    <p class="text-muted small mb-0">Danh sách đơn hàng</p>
                </div>
            </div>

            <div class="card border shadow-sm rounded-3 mb-4">
                <div class="card-body p-3">
                    <form action="" method="GET" class="row g-2 align-items-center mb-3">
                        <div class="col-md">
                            <input type="text" name="searchKey" class="form-control"
                                   value="<?php echo htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Tìm tên người nhận hoặc SĐT" aria-label="Từ khoá">
                        </div>
                        <div class="col-md">
                            <select name="status" class="form-select" aria-label="Trạng thái đơn">
                                <option value="">Tất cả trạng thái</option>
                                <option value="0" <?php if ($status === '0') echo 'selected'; ?>>Chờ xác nhận</option>
                                <option value="1" <?php if ($status === '1') echo 'selected'; ?>>Đã xác nhận</option>
                                <option value="2" <?php if ($status === '2') echo 'selected'; ?>>Đang giao</option>
                                <option value="3" <?php if ($status === '3') echo 'selected'; ?>>Đã giao</option>
                                <option value="4" <?php if ($status === '4') echo 'selected'; ?>>Đã hủy</option>
                            </select>
                        </div>
                        <div class="col-md-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Lọc</button>
                            <a href="/admin/orders" class="btn btn-secondary">Xoá lọc</a>
                        </div>
                    </form>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">Mã đơn</th><th scope="col">Người nhận</th><th scope="col">Điện thoại</th><th scope="col">Thanh toán</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                             <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?php echo $o['order_id']; ?></td>
                                <td><?php echo $o['receiver_name']; ?></td>
                                <td><?php echo $o['phone']; ?></td>
                                <td><?php echo $o['payment_method']; ?></td>
                                <td>
                                    <?php
                                        if ($o['order_status'] == 3) echo '<span class="badge text-bg-success">Đã giao</span>';
                                        elseif ($o['order_status'] == 2) echo '<span class="badge text-bg-primary">Đang giao</span>';
                                        elseif ($o['order_status'] == 1) echo '<span class="badge text-bg-info">Đã xác nhận</span>';
                                        elseif ($o['order_status'] == 4) echo '<span class="badge text-bg-secondary">Đã hủy</span>';
                                        else echo '<span class="badge text-bg-warning">Chờ xác nhận</span>';
                                    ?>
                                </td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="/admin/orders/detail?id=<?php echo $o['order_id']; ?>" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                              <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <span class="text-muted small">Tổng cộng: <strong><?php echo count($orders); ?></strong> đơn hàng</span>
                    <?php echo $paginationHtml; ?>
                </div>
            </div>
        </section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>
 <?php require_once 'admin/views/partials/footer.php'; ?>

