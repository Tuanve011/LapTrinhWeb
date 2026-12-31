<!-- Chân trang -->
    <!-- ==================== BẮT ĐẦU FOOTER (chân trang) ==================== -->
    <footer class="bg-dark text-white text-center py-3 small border-top border-secondary">&copy; 2026 VE MUSIC</footer>
    <!-- ==================== KẾT THÚC FOOTER (chân trang) ==================== -->
    </div>

    <div class="modal fade" id="products-deleteModal" tabindex="-1" aria-labelledby="products-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="products-deleteModalTitle">Chuyển vào thùng rác?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Bạn có thể khôi phục lại trong Thùng rác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Chuyển vào thùng rác</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="products-trash-restoreModal" tabindex="-1" aria-labelledby="products-trash-restoreModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="products-trash-restoreModalTitle">Khôi phục?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Mục này sẽ quay lại danh sách.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-success">Khôi phục</button></form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="products-trash-deleteModal" tabindex="-1" aria-labelledby="products-trash-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="products-trash-deleteModalTitle">Xóa vĩnh viễn?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Thao tác này không thể hoàn tác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Xóa vĩnh viễn</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="categories-deleteModal" tabindex="-1" aria-labelledby="categories-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="categories-deleteModalTitle">Chuyển vào thùng rác?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Bạn có thể khôi phục lại trong Thùng rác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Chuyển vào thùng rác</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="categories-trash-restoreModal" tabindex="-1" aria-labelledby="categories-trash-restoreModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="categories-trash-restoreModalTitle">Khôi phục?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Mục này sẽ quay lại danh sách.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-success">Khôi phục</button></form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="categories-trash-deleteModal" tabindex="-1" aria-labelledby="categories-trash-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="categories-trash-deleteModalTitle">Xóa vĩnh viễn?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Thao tác này không thể hoàn tác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Xóa vĩnh viễn</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="brands-deleteModal" tabindex="-1" aria-labelledby="brands-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="brands-deleteModalTitle">Chuyển vào thùng rác?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Bạn có thể khôi phục lại trong Thùng rác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Chuyển vào thùng rác</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="brands-trash-restoreModal" tabindex="-1" aria-labelledby="brands-trash-restoreModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="brands-trash-restoreModalTitle">Khôi phục?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Mục này sẽ quay lại danh sách.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-success">Khôi phục</button></form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="brands-trash-deleteModal" tabindex="-1" aria-labelledby="brands-trash-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="brands-trash-deleteModalTitle">Xóa vĩnh viễn?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Thao tác này không thể hoàn tác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Xóa vĩnh viễn</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="posts-deleteModal" tabindex="-1" aria-labelledby="posts-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="posts-deleteModalTitle">Chuyển vào thùng rác?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Bạn có thể khôi phục lại trong Thùng rác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Chuyển vào thùng rác</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="posts-trash-restoreModal" tabindex="-1" aria-labelledby="posts-trash-restoreModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="posts-trash-restoreModalTitle">Khôi phục?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Mục này sẽ quay lại danh sách.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-success">Khôi phục</button></form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="posts-trash-deleteModal" tabindex="-1" aria-labelledby="posts-trash-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="posts-trash-deleteModalTitle">Xóa vĩnh viễn?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Thao tác này không thể hoàn tác.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Xóa vĩnh viễn</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="users-lockModal" tabindex="-1" aria-labelledby="users-lockModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="users-lockModalTitle">Khóa tài khoản?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Người dùng sẽ không đăng nhập được cho đến khi mở khóa.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Khóa tài khoản</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="reviews-deleteModal" tabindex="-1" aria-labelledby="reviews-deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviews-deleteModalTitle">Xóa đánh giá?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">Đánh giá sẽ bị xóa vĩnh viễn.</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <!-- Khi làm PHP: thêm <input type="hidden" name="id"> cho bản ghi cần xử lý -->
                    <form method="post"><button type="submit" class="btn btn-danger">Xóa</button></form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="contacts-messageModal" tabindex="-1" aria-labelledby="contacts-messageTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="contacts-messageTitle">Hỏi sản phẩm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Trần Thị Bình - binh@example.com</p>
                    <p class="mb-0">Shop còn đĩa K-Pop không?</p>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-danger" href="mailto:binh@example.com"><i class="bi bi-reply me-1"></i>Trả lời</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
