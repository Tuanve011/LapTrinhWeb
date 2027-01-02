 <div class="d-lg-flex min-vh-100 bg-light">
        <!-- Menu bên trái -->
        <!-- ==================== BẮT ĐẦU CATEGORY (menu bên trái) ==================== -->
    <aside class="col-lg-2 bg-white border-end flex-shrink-0">
            <div class="offcanvas-lg offcanvas-start bg-white" tabindex="-1" id="sidebar" aria-label="Menu quản trị">
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title fw-bold">Menu quản lý</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Đóng"></button>
                </div>
                <div class="offcanvas-body flex-column p-3">
                    <div class="bg-primary text-white rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-grid-fill"></i>
                        <span>Menu quản lý</span>
                    </div>

                    <div class="list-group list-group-flush border rounded-3 overflow-hidden mb-4">
                      
                        <a class="list-group-item list-group-item-action active d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/products">
                            <i class="bi bi-disc"></i>Sản phẩm
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/categories">
                            <i class="bi bi-tags"></i>Danh mục
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/brands">
                            <i class="bi bi-building"></i>Thương hiệu
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/posts">
                            <i class="bi bi-newspaper"></i>Bài viết
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/orders">
                            <i class="bi bi-receipt"></i>Đơn hàng
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/users">
                            <i class="bi bi-people"></i>Người dùng
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/reviews">
                            <i class="bi bi-star"></i>Đánh giá
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/contacts">
                            <i class="bi bi-envelope"></i>Liên hệ
                        </a>
                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2" href="<?php echo BASE_URL; ?>admin/settings">
                            <i class="bi bi-gear"></i>Cài đặt
                        </a>
                    </div>

                    <div class="border-top pt-3">
                        <div class="fw-bold text-dark d-flex align-items-center gap-2 mb-2 px-1">
                            <i class="bi bi-bar-chart-fill"></i>
                            <span>Thống kê</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1 px-1 small">
                            <span class="text-secondary">Tổng sản phẩm</span>
                            <span class="fw-bold text-dark">250</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1 px-1 small">
                            <span class="text-secondary">Đang bán</span>
                            <span class="fw-bold text-dark">250</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    <!-- ==================== KẾT THÚC CATEGORY (menu bên trái) ==================== -->