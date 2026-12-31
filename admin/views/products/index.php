   <!-- Nội dung chính -->
        <!-- ==================== BẮT ĐẦU MAIN (nội dung chính) ==================== -->
    <main class="flex-grow-1 overflow-hidden p-3 p-lg-4">
<!-- ---------- MAIN: Tổng quan (#index) ---------- -->
<section data-page="index" data-title="Tổng quan - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Tổng quan</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
                <div class="col">
                    <div class="card text-bg-dark border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small">Sản phẩm</p>
                                <p class="h3 mb-0">250</p>
                            </div>
                            <i class="bi bi-disc fs-1"></i>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-bg-danger border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small">Đơn hàng</p>
                                <p class="h3 mb-0">5</p>
                            </div>
                            <i class="bi bi-receipt fs-1"></i>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-bg-warning border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small">Người dùng</p>
                                <p class="h3 mb-0">5</p>
                            </div>
                            <i class="bi bi-people fs-1"></i>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-bg-dark border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 small">Liên hệ chưa đọc</p>
                                <p class="h3 mb-0">1</p>
                            </div>
                            <i class="bi bi-envelope fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white fw-bold py-3">Đơn hàng gần đây</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">Mã đơn</th><th scope="col">Người nhận</th><th scope="col">Điện thoại</th><th scope="col">Thanh toán</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#1</td>
                                <td>Nguyễn Văn An</td>
                                <td>0900000002</td>
                                <td>COD</td>
                                <td><span class="badge text-bg-success">Đã giao</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#2</td>
                                <td>Trần Thị Bình</td>
                                <td>0900000003</td>
                                <td>Chuyển khoản</td>
                                <td><span class="badge text-bg-primary">Đang giao</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#3</td>
                                <td>Lê Minh Châu</td>
                                <td>0900000004</td>
                                <td>COD</td>
                                <td><span class="badge text-bg-warning">Chờ xác nhận</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#4</td>
                                <td>Phạm Quốc Dũng</td>
                                <td>0900000005</td>
                                <td>COD</td>
                                <td><span class="badge text-bg-secondary">Đã hủy</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#5</td>
                                <td>Nguyễn Văn An</td>
                                <td>0900000002</td>
                                <td>Chuyển khoản</td>
                                <td><span class="badge text-bg-info">Đã xác nhận</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Sản phẩm (#products) ---------- -->
<section data-page="products" data-title="Sản phẩm - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Sản phẩm</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#products-trash"><i class="bi bi-trash me-1"></i>Thùng rác</a><a class="btn btn-danger" href="#product-form"><i class="bi bi-plus-lg me-1"></i>Thêm sản phẩm</a></div>
            </div>

            <form class="row g-2 mb-3" method="get">
                <div class="col-12 col-md">
                    <input type="search" class="form-control" name="searchKey" placeholder="Tìm tên sản phẩm..." aria-label="Tìm tên sản phẩm...">
                </div>
                <div class="col-6 col-md-auto">
                    <select class="form-select" name="category" aria-label="Tất cả danh mục">
                        <option value="">Tất cả danh mục</option>
                        <option value="1">V-Pop</option>
                        <option value="2">US-UK</option>
                        <option value="3">K-Pop</option>
                        <option value="4">C-Pop</option>
                        <option value="5">Rap / Hip-hop</option>
                        <option value="6">R&amp;B / Soul</option>
                        <option value="7">Ballad</option>
                        <option value="8">EDM</option>
                        <option value="9">Indie</option>
                        <option value="10">Lofi / Chill</option>
                    </select>
                </div>
                <div class="col-6 col-md-auto">
                    <select class="form-select" name="brand" aria-label="Tất cả thương hiệu">
                        <option value="">Tất cả thương hiệu</option>
                        <option value="1">Universal Music Group</option>
                        <option value="2">Sony Music Entertainment</option>
                        <option value="3">Warner Music Group</option>
                        <option value="4">M-TP Entertainment</option>
                        <option value="5">HYBE</option>
                        <option value="6">SM Entertainment</option>
                        <option value="7">YG Entertainment</option>
                        <option value="8">JYP Entertainment</option>
                    </select>
                </div>
                <div class="col-12 col-md-auto d-grid">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-funnel me-1"></i>Lọc</button>
                </div>
            </form>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Ảnh</th><th scope="col">Tên sản phẩm</th><th scope="col">Danh mục</th><th scope="col">Thương hiệu</th><th scope="col">Giá</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><span class="d-inline-flex p-2 rounded-3 bg-dark text-warning"><i class="bi bi-disc fs-5"></i></span></td>
                                <td>Đĩa V-Pop Vol.1</td>
                                <td>V-Pop</td>
                                <td>Warner Music Group</td>
                                <td><span class="text-danger fw-bold">155.000đ</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#product-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#products-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><span class="d-inline-flex p-2 rounded-3 bg-dark text-warning"><i class="bi bi-disc fs-5"></i></span></td>
                                <td>Đĩa V-Pop Vol.2</td>
                                <td>V-Pop</td>
                                <td>M-TP Entertainment</td>
                                <td><span class="text-danger fw-bold">160.000đ</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#product-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#products-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><span class="d-inline-flex p-2 rounded-3 bg-dark text-warning"><i class="bi bi-disc fs-5"></i></span></td>
                                <td>Đĩa V-Pop Vol.3</td>
                                <td>V-Pop</td>
                                <td>HYBE</td>
                                <td><span class="text-danger fw-bold">165.000đ</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#product-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#products-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><span class="d-inline-flex p-2 rounded-3 bg-dark text-warning"><i class="bi bi-disc fs-5"></i></span></td>
                                <td>Đĩa V-Pop Vol.4</td>
                                <td>V-Pop</td>
                                <td>SM Entertainment</td>
                                <td><span class="text-danger fw-bold">170.000đ</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#product-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#products-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><span class="d-inline-flex p-2 rounded-3 bg-dark text-warning"><i class="bi bi-disc fs-5"></i></span></td>
                                <td>Đĩa V-Pop Vol.5</td>
                                <td>V-Pop</td>
                                <td>YG Entertainment</td>
                                <td><span class="text-danger fw-bold">175.000đ</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#product-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#products-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <nav class="mt-4" aria-label="Phân trang">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item disabled"><a class="page-link link-danger" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">2</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">&raquo;</a></li>
                </ul>
            </nav>
        
</section>
<!-- ---------- MAIN: Thêm / sửa sản phẩm (#product-form) ---------- -->
<section data-page="product-form" data-title="Thêm / sửa sản phẩm - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thêm / sửa sản phẩm</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 ">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="product-form-product_name" class="form-label">Tên sản phẩm</label>
                                        <input type="text" class="form-control" id="product-form-product_name" name="product_name" required maxlength="100">
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-slug" class="form-label">Đường dẫn (slug)</label>
                                        <input type="text" class="form-control" id="product-form-slug" name="slug" required maxlength="150">
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-summary" class="form-label">Mô tả ngắn</label>
                                        <textarea class="form-control" id="product-form-summary" name="summary" rows="2" maxlength="200"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-detail" class="form-label">Chi tiết</label>
                                        <textarea class="form-control" id="product-form-detail" name="detail" rows="7"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 ">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="product-form-cat_id" class="form-label">Danh mục</label>
                                        <select class="form-select" id="product-form-cat_id" name="cat_id">
                                            <option value="1">V-Pop</option>
                                            <option value="2">US-UK</option>
                                            <option value="3">K-Pop</option>
                                            <option value="4">C-Pop</option>
                                            <option value="5">Rap / Hip-hop</option>
                                            <option value="6">R&amp;B / Soul</option>
                                            <option value="7">Ballad</option>
                                            <option value="8">EDM</option>
                                            <option value="9">Indie</option>
                                            <option value="10">Lofi / Chill</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-brand_id" class="form-label">Thương hiệu</label>
                                        <select class="form-select" id="product-form-brand_id" name="brand_id">
                                            <option value="1">Universal Music Group</option>
                                            <option value="2">Sony Music Entertainment</option>
                                            <option value="3">Warner Music Group</option>
                                            <option value="4">M-TP Entertainment</option>
                                            <option value="5">HYBE</option>
                                            <option value="6">SM Entertainment</option>
                                            <option value="7">YG Entertainment</option>
                                            <option value="8">JYP Entertainment</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-price" class="form-label">Giá (đ)</label>
                                        <input type="number" class="form-control" id="product-form-price" name="price" required min="0" step="1000">
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-image" class="form-label">Hình ảnh</label>
                                        <input type="file" class="form-control" id="product-form-image" name="image" accept="image/*">
                                    </div>
                                    <div class="col-12">
                                        <label for="product-form-status" class="form-label">Trạng thái</label>
                                        <select class="form-select" id="product-form-status" name="status">
                                            <option value="1">Hiển thị</option>
                                            <option value="0">Ẩn</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-check-lg me-1"></i>Lưu</button>
                    <a href="#products" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        
</section>
<!-- ---------- MAIN: Thùng rác - Sản phẩm (#products-trash) ---------- -->
<section data-page="products-trash" data-title="Thùng rác - Sản phẩm - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thùng rác - Sản phẩm</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#products"><i class="bi bi-arrow-left me-1"></i>Danh sách</a></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Ảnh</th><th scope="col">Tên sản phẩm</th><th scope="col">Danh mục</th><th scope="col">Thương hiệu</th><th scope="col">Giá</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>5</td>
                                <td><span class="d-inline-flex p-2 rounded-3 bg-dark text-warning"><i class="bi bi-disc fs-5"></i></span></td>
                                <td>Đĩa V-Pop Vol.5</td>
                                <td>V-Pop</td>
                                <td>YG Entertainment</td>
                                <td><span class="text-danger fw-bold">175.000đ</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" data-bs-target="#products-trash-restoreModal"><i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#products-trash-deleteModal"><i class="bi bi-x-lg me-1"></i>Xóa vĩnh viễn</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Danh mục (#categories) ---------- -->
<section data-page="categories" data-title="Danh mục - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Danh mục</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#categories-trash"><i class="bi bi-trash me-1"></i>Thùng rác</a><a class="btn btn-danger" href="#category-form"><i class="bi bi-plus-lg me-1"></i>Thêm danh mục</a></div>
            </div>

            <form class="row g-2 mb-3" method="get">
                <div class="col-12 col-md">
                    <input type="search" class="form-control" name="searchKey" placeholder="Tìm tên danh mục..." aria-label="Tìm tên danh mục...">
                </div>
                <div class="col-12 col-md-auto d-grid">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-funnel me-1"></i>Lọc</button>
                </div>
            </form>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tên danh mục</th><th scope="col">Slug</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>V-Pop</td>
                                <td>v-pop</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>US-UK</td>
                                <td>us-uk</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>K-Pop</td>
                                <td>k-pop</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>C-Pop</td>
                                <td>c-pop</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Rap / Hip-hop</td>
                                <td>rap-hip-hop</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>R&amp;B / Soul</td>
                                <td>rnb-soul</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>Ballad</td>
                                <td>ballad</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>EDM</td>
                                <td>edm</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>Indie</td>
                                <td>indie</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>Lofi / Chill</td>
                                <td>lofi-chill</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#category-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <nav class="mt-4" aria-label="Phân trang">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item disabled"><a class="page-link link-danger" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">2</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">&raquo;</a></li>
                </ul>
            </nav>
        
</section>
<!-- ---------- MAIN: Thêm / sửa danh mục (#category-form) ---------- -->
<section data-page="category-form" data-title="Thêm / sửa danh mục - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thêm / sửa danh mục</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form method="post">
                <div class="card border-0 shadow-sm rounded-4 col-lg-6">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="category-form-cat_name" class="form-label">Tên danh mục</label>
                                <input type="text" class="form-control" id="category-form-cat_name" name="cat_name" required maxlength="100">
                            </div>
                            <div class="col-12">
                                <label for="category-form-slug" class="form-label">Đường dẫn (slug)</label>
                                <input type="text" class="form-control" id="category-form-slug" name="slug" required>
                            </div>
                            <div class="col-12">
                                <label for="category-form-status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="category-form-status" name="status">
                                    <option value="1">Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-check-lg me-1"></i>Lưu</button>
                    <a href="#categories" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        
</section>
<!-- ---------- MAIN: Thùng rác - Danh mục (#categories-trash) ---------- -->
<section data-page="categories-trash" data-title="Thùng rác - Danh mục - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thùng rác - Danh mục</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#categories"><i class="bi bi-arrow-left me-1"></i>Danh sách</a></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tên danh mục</th><th scope="col">Slug</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>10</td>
                                <td>Lofi / Chill</td>
                                <td>lofi-chill</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" data-bs-target="#categories-trash-restoreModal"><i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#categories-trash-deleteModal"><i class="bi bi-x-lg me-1"></i>Xóa vĩnh viễn</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Thương hiệu (#brands) ---------- -->
<section data-page="brands" data-title="Thương hiệu - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thương hiệu</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#brands-trash"><i class="bi bi-trash me-1"></i>Thùng rác</a><a class="btn btn-danger" href="#brand-form"><i class="bi bi-plus-lg me-1"></i>Thêm thương hiệu</a></div>
            </div>

            <form class="row g-2 mb-3" method="get">
                <div class="col-12 col-md">
                    <input type="search" class="form-control" name="searchKey" placeholder="Tìm tên thương hiệu..." aria-label="Tìm tên thương hiệu...">
                </div>
                <div class="col-12 col-md-auto d-grid">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-funnel me-1"></i>Lọc</button>
                </div>
            </form>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tên thương hiệu</th><th scope="col">Slug</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Universal Music Group</td>
                                <td>universal-music-group</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Sony Music Entertainment</td>
                                <td>sony-music-entertainment</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Warner Music Group</td>
                                <td>warner-music-group</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>M-TP Entertainment</td>
                                <td>m-tp-entertainment</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>HYBE</td>
                                <td>hybe</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>SM Entertainment</td>
                                <td>sm-entertainment</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>YG Entertainment</td>
                                <td>yg-entertainment</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>JYP Entertainment</td>
                                <td>jyp-entertainment</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#brand-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <nav class="mt-4" aria-label="Phân trang">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item disabled"><a class="page-link link-danger" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">2</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">&raquo;</a></li>
                </ul>
            </nav>
        
</section>
<!-- ---------- MAIN: Thêm / sửa thương hiệu (#brand-form) ---------- -->
<section data-page="brand-form" data-title="Thêm / sửa thương hiệu - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thêm / sửa thương hiệu</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form method="post">
                <div class="card border-0 shadow-sm rounded-4 col-lg-6">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="brand-form-brand_name" class="form-label">Tên thương hiệu</label>
                                <input type="text" class="form-control" id="brand-form-brand_name" name="brand_name" required maxlength="100">
                            </div>
                            <div class="col-12">
                                <label for="brand-form-slug" class="form-label">Đường dẫn (slug)</label>
                                <input type="text" class="form-control" id="brand-form-slug" name="slug" required>
                            </div>
                            <div class="col-12">
                                <label for="brand-form-status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="brand-form-status" name="status">
                                    <option value="1">Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-check-lg me-1"></i>Lưu</button>
                    <a href="#brands" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        
</section>
<!-- ---------- MAIN: Thùng rác - Thương hiệu (#brands-trash) ---------- -->
<section data-page="brands-trash" data-title="Thùng rác - Thương hiệu - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thùng rác - Thương hiệu</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#brands"><i class="bi bi-arrow-left me-1"></i>Danh sách</a></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tên thương hiệu</th><th scope="col">Slug</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>8</td>
                                <td>JYP Entertainment</td>
                                <td>jyp-entertainment</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" data-bs-target="#brands-trash-restoreModal"><i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#brands-trash-deleteModal"><i class="bi bi-x-lg me-1"></i>Xóa vĩnh viễn</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Bài viết (#posts) ---------- -->
<section data-page="posts" data-title="Bài viết - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Bài viết</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#posts-trash"><i class="bi bi-trash me-1"></i>Thùng rác</a><a class="btn btn-danger" href="#post-form"><i class="bi bi-plus-lg me-1"></i>Thêm bài viết</a></div>
            </div>

            <form class="row g-2 mb-3" method="get">
                <div class="col-12 col-md">
                    <input type="search" class="form-control" name="searchKey" placeholder="Tìm tiêu đề..." aria-label="Tìm tiêu đề...">
                </div>
                <div class="col-12 col-md-auto d-grid">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-funnel me-1"></i>Lọc</button>
                </div>
            </form>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tiêu đề</th><th scope="col">Loại</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Cách bảo quản đĩa CD</td>
                                <td><span class="badge text-bg-dark">Bài viết</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#post-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>V-Pop cho người mới nghe</td>
                                <td><span class="badge text-bg-dark">Bài viết</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#post-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Góc nghe nhạc Lofi</td>
                                <td><span class="badge text-bg-dark">Bài viết</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#post-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Giới thiệu</td>
                                <td><span class="badge text-bg-warning">Trang</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#post-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Chính sách đổi trả</td>
                                <td><span class="badge text-bg-warning">Trang</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#post-form" aria-label="Sửa"><i class="bi bi-pencil"></i></a><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <nav class="mt-4" aria-label="Phân trang">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item disabled"><a class="page-link link-danger" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">2</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">&raquo;</a></li>
                </ul>
            </nav>
        
</section>
<!-- ---------- MAIN: Thêm / sửa bài viết (#post-form) ---------- -->
<section data-page="post-form" data-title="Thêm / sửa bài viết - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thêm / sửa bài viết</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="card border-0 shadow-sm rounded-4 ">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="post-form-title" class="form-label">Tiêu đề</label>
                                <input type="text" class="form-control" id="post-form-title" name="title" required maxlength="255">
                            </div>
                            <div class="col-12">
                                <label for="post-form-slug" class="form-label">Đường dẫn (slug)</label>
                                <input type="text" class="form-control" id="post-form-slug" name="slug" required>
                            </div>
                            <div class="col-md-6">
                                <label for="post-form-type" class="form-label">Loại</label>
                                <select class="form-select" id="post-form-type" name="type">
                                    <option value="post">Bài viết</option>
                                    <option value="page">Trang</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="post-form-image" class="form-label">Hình ảnh</label>
                                <input type="file" class="form-control" id="post-form-image" name="image" accept="image/*">
                            </div>
                            <div class="col-12">
                                <label for="post-form-summary" class="form-label">Tóm tắt</label>
                                <textarea class="form-control" id="post-form-summary" name="summary" rows="2" maxlength="500"></textarea>
                            </div>
                            <div class="col-12">
                                <label for="post-form-content" class="form-label">Nội dung</label>
                                <textarea class="form-control" id="post-form-content" name="content" rows="10" required></textarea>
                            </div>
                            <div class="col-12">
                                <label for="post-form-status" class="form-label">Trạng thái</label>
                                <select class="form-select" id="post-form-status" name="status">
                                    <option value="1">Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-check-lg me-1"></i>Lưu</button>
                    <a href="#posts" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        
</section>
<!-- ---------- MAIN: Thùng rác - Bài viết (#posts-trash) ---------- -->
<section data-page="posts-trash" data-title="Thùng rác - Bài viết - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Thùng rác - Bài viết</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#posts"><i class="bi bi-arrow-left me-1"></i>Danh sách</a></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Tiêu đề</th><th scope="col">Loại</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>3</td>
                                <td>Góc nghe nhạc Lofi</td>
                                <td><span class="badge text-bg-dark">Bài viết</span></td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" data-bs-target="#posts-trash-restoreModal"><i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#posts-trash-deleteModal"><i class="bi bi-x-lg me-1"></i>Xóa vĩnh viễn</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Đơn hàng (#orders) ---------- -->
<section data-page="orders" data-title="Đơn hàng - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Đơn hàng</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form class="row g-2 mb-3" method="get">
                <div class="col-12 col-md">
                    <input type="search" class="form-control" name="searchKey" placeholder="Tìm tên hoặc số điện thoại..." aria-label="Tìm đơn hàng">
                </div>
                <div class="col-12 col-md-auto">
                    <select class="form-select" name="order_status" aria-label="Trạng thái đơn">
                        <option value="">Tất cả trạng thái</option>
                        <option value="0">Chờ xác nhận</option>
                        <option value="1">Đã xác nhận</option>
                        <option value="2">Đang giao</option>
                        <option value="3">Đã giao</option>
                        <option value="4">Đã hủy</option>
                    </select>
                </div>
                <div class="col-12 col-md-auto d-grid"><button type="submit" class="btn btn-danger">Lọc</button></div>
            </form>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">Mã đơn</th><th scope="col">Người nhận</th><th scope="col">Điện thoại</th><th scope="col">Thanh toán</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#1</td>
                                <td>Nguyễn Văn An</td>
                                <td>0900000002</td>
                                <td>COD</td>
                                <td><span class="badge text-bg-success">Đã giao</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#2</td>
                                <td>Trần Thị Bình</td>
                                <td>0900000003</td>
                                <td>Chuyển khoản</td>
                                <td><span class="badge text-bg-primary">Đang giao</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#3</td>
                                <td>Lê Minh Châu</td>
                                <td>0900000004</td>
                                <td>COD</td>
                                <td><span class="badge text-bg-warning">Chờ xác nhận</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#4</td>
                                <td>Phạm Quốc Dũng</td>
                                <td>0900000005</td>
                                <td>COD</td>
                                <td><span class="badge text-bg-secondary">Đã hủy</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <tr>
                                <td>#5</td>
                                <td>Nguyễn Văn An</td>
                                <td>0900000002</td>
                                <td>Chuyển khoản</td>
                                <td><span class="badge text-bg-info">Đã xác nhận</span></td>
                                <td><a class="btn btn-sm btn-outline-dark me-1" href="#order-detail" aria-label="Xem"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <nav class="mt-4" aria-label="Phân trang">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item disabled"><a class="page-link link-danger" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">2</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">&raquo;</a></li>
                </ul>
            </nav>
        
</section>
<!-- ---------- MAIN: Đơn hàng #3 (#order-detail) ---------- -->
<section data-page="order-detail" data-title="Đơn hàng #3 - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Đơn hàng #3</h1>
                <div class="d-flex gap-2"><a class="btn btn-outline-dark" href="#orders"><i class="bi bi-arrow-left me-1"></i>Danh sách</a></div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white fw-bold py-3">Sản phẩm trong đơn</div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-nowrap mb-0">
                                <thead class="table-dark">
                                    <tr><th scope="col">Sản phẩm</th><th scope="col">Đơn giá</th><th scope="col">Số lượng</th><th scope="col">Thành tiền</th></tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Đĩa V-Pop Vol.1</td>
                                        <td>155.000đ</td>
                                        <td>1</td>
                                        <td>155.000đ</td>
                                    </tr>
                                    <tr>
                                        <td>Đĩa V-Pop Vol.2</td>
                                        <td>160.000đ</td>
                                        <td>2</td>
                                        <td>320.000đ</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white text-end py-3">Tổng cộng: <span class="h5 text-danger fw-bold">475.000đ</span></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white fw-bold py-3">Thông tin giao hàng</div>
                        <div class="card-body">
                            <dl class="mb-0">
                                <dt>Người nhận</dt><dd>Lê Minh Châu</dd>
                                <dt>Điện thoại</dt><dd>0900000004</dd>
                                <dt>Địa chỉ</dt><dd>Đà Nẵng</dd>
                                <dt>Thanh toán</dt><dd>COD</dd>
                                <dt>Ghi chú</dt><dd class="mb-0">Không có</dd>
                            </dl>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm rounded-4 ">
                        <div class="card-header bg-white fw-bold py-3">Xử lý đơn</div>
                        <form class="card-body" method="post">
                            <div class="col-12">
                                <label for="order-detail-order_status" class="form-label">Trạng thái đơn hàng</label>
                                <select class="form-select" id="order-detail-order_status" name="order_status">
                                    <option value="0">Chờ xác nhận</option>
                                    <option value="1">Đã xác nhận</option>
                                    <option value="2">Đang giao</option>
                                    <option value="3">Đã giao</option>
                                    <option value="4">Đã hủy</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-danger w-100 mt-3">Cập nhật</button>
                        </form>
                    </div>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Người dùng (#users) ---------- -->
<section data-page="users" data-title="Người dùng - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Người dùng</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form class="row g-2 mb-3" method="get">
                <div class="col-12 col-md">
                    <input type="search" class="form-control" name="searchKey" placeholder="Tìm tên hoặc email..." aria-label="Tìm tên hoặc email...">
                </div>
                <div class="col-12 col-md-auto d-grid">
                    <button type="submit" class="btn btn-danger"><i class="bi bi-funnel me-1"></i>Lọc</button>
                </div>
            </form>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">ID</th><th scope="col">Họ tên</th><th scope="col">Email</th><th scope="col">Điện thoại</th><th scope="col">Vai trò</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Quản trị viên</td>
                                <td>admin@example.com</td>
                                <td>0900000001</td>
                                <td><span class="badge text-bg-danger">Admin</span></td>
                                <td><span class="badge text-bg-success">Hoạt động</span></td>
                                <td>—</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Nguyễn Văn An</td>
                                <td>an@example.com</td>
                                <td>0900000002</td>
                                <td><span class="badge text-bg-dark">Khách hàng</span></td>
                                <td><span class="badge text-bg-success">Hoạt động</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#users-lockModal"><i class="bi bi-lock me-1"></i>Khóa</button></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Trần Thị Bình</td>
                                <td>binh@example.com</td>
                                <td>0900000003</td>
                                <td><span class="badge text-bg-dark">Khách hàng</span></td>
                                <td><span class="badge text-bg-success">Hoạt động</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#users-lockModal"><i class="bi bi-lock me-1"></i>Khóa</button></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Lê Minh Châu</td>
                                <td>chau@example.com</td>
                                <td>0900000004</td>
                                <td><span class="badge text-bg-dark">Khách hàng</span></td>
                                <td><span class="badge text-bg-success">Hoạt động</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#users-lockModal"><i class="bi bi-lock me-1"></i>Khóa</button></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Phạm Quốc Dũng</td>
                                <td>dung@example.com</td>
                                <td>0900000005</td>
                                <td><span class="badge text-bg-dark">Khách hàng</span></td>
                                <td><span class="badge text-bg-success">Hoạt động</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#users-lockModal"><i class="bi bi-lock me-1"></i>Khóa</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <nav class="mt-4" aria-label="Phân trang">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item disabled"><a class="page-link link-danger" href="#">&laquo;</a></li>
                    <li class="page-item active"><a class="page-link bg-danger border-danger" href="#">1</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">2</a></li>
                    <li class="page-item"><a class="page-link link-danger" href="#">&raquo;</a></li>
                </ul>
            </nav>
        
</section>
<!-- ---------- MAIN: Đánh giá (#reviews) ---------- -->
<section data-page="reviews" data-title="Đánh giá - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Đánh giá</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">Khách hàng</th><th scope="col">Sản phẩm</th><th scope="col">Số sao</th><th scope="col">Nội dung</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Nguyễn Văn An</td>
                                <td>Đĩa V-Pop Vol.1</td>
                                <td><span class="text-warning" aria-label="5 trên 5 sao"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span></td>
                                <td>Đĩa đẹp, âm thanh tốt</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-dark me-1"><i class="bi bi-eye-slash me-1"></i>Ẩn</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reviews-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>Nguyễn Văn An</td>
                                <td>Sản phẩm #26</td>
                                <td><span class="text-warning" aria-label="4 trên 5 sao"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i></span></td>
                                <td>Giao hàng nhanh</td>
                                <td><span class="badge text-bg-success">Hiển thị</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-dark me-1"><i class="bi bi-eye-slash me-1"></i>Ẩn</button><button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reviews-deleteModal" aria-label="Xóa"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Liên hệ (#contacts) ---------- -->
<section data-page="contacts" data-title="Liên hệ - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Liên hệ</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-nowrap mb-0">
                        <thead class="table-dark">
                            <tr><th scope="col">Họ tên</th><th scope="col">Email</th><th scope="col">Chủ đề</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Nguyễn Văn An</td>
                                <td>an@example.com</td>
                                <td>Hỏi về đơn hàng</td>
                                <td><span class="badge text-bg-secondary">Đã đọc</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#contacts-messageModal"><i class="bi bi-envelope-open me-1"></i>Đọc</button></td>
                            </tr>
                            <tr>
                                <td>Trần Thị Bình</td>
                                <td>binh@example.com</td>
                                <td>Hỏi sản phẩm</td>
                                <td><span class="badge text-bg-warning">Chưa đọc</span></td>
                                <td><button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#contacts-messageModal"><i class="bi bi-envelope-open me-1"></i>Đọc</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
</section>
<!-- ---------- MAIN: Cài đặt cửa hàng (#settings) ---------- -->
<section data-page="settings" data-title="Cài đặt cửa hàng - VE MUSIC Admin" hidden>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Cài đặt cửa hàng</h1>
                <div class="d-flex gap-2"></div>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="card border-0 shadow-sm rounded-4 col-lg-8">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="settings-site_name" class="form-label">Tên cửa hàng</label>
                                <input type="text" class="form-control" id="settings-site_name" name="site_name" value="VE MUSIC" required>
                            </div>
                            <div class="col-md-6">
                                <label for="settings-logo" class="form-label">Logo</label>
                                <input type="file" class="form-control" id="settings-logo" name="logo" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label for="settings-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="settings-email" name="email" value="contact@vemusic.vn">
                            </div>
                            <div class="col-md-6">
                                <label for="settings-phone" class="form-label">Hotline</label>
                                <input type="tel" class="form-control" id="settings-phone" name="phone" value="0901 234 567" maxlength="15">
                            </div>
                            <div class="col-12">
                                <label for="settings-address" class="form-label">Địa chỉ</label>
                                <input type="text" class="form-control" id="settings-address" name="address" value="123 Đường Âm Nhạc, Quận 1, TP. Hồ Chí Minh">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-danger mt-4"><i class="bi bi-check-lg me-1"></i>Lưu cài đặt</button>
            </form>
        
</section>
        </main>
    <!-- ==================== KẾT THÚC MAIN (nội dung chính) ==================== -->
    </div>

