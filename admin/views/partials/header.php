<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tổng quan - VE MUSIC Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>[hidden]{display:none!important}</style>
</head>
<body class="bg-light">

<main data-page="login" data-title="Đăng nhập - VE MUSIC Admin" hidden class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header text-bg-dark text-center py-4">
                    <h1 class="h4 fw-bold mb-0"><i class="bi bi-vinyl-fill me-2"></i>VE MUSIC <span class="badge text-bg-warning">Admin</span></h1>
                </div>
                <form class="card-body p-4" method="post">
                    <div class="mb-3">
                        <label for="login-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="login-email" name="email" autocomplete="username" required>
                    </div>
                    <div class="mb-4">
                        <label for="login-password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="login-password" name="password" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập</button>
                </form>
            </div>
        </div>
    </main>

    <div id="app">

    <!-- Thanh trên cùng -->
    <!-- ==================== BẮT ĐẦU HEADER (thanh trên cùng) ==================== -->
    <nav class="navbar navbar-dark bg-dark border-bottom border-secondary sticky-top py-3">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-2">
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Mở menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand fw-bold" href="#index"><i class="bi bi-vinyl-fill me-2"></i>VE MUSIC <span class="badge text-bg-warning">Admin</span></a>
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-1"></i><span class="d-none d-sm-inline">Quản trị viên</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/"><i class="bi bi-shop me-2"></i>Xem trang bán hàng</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#login"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- ==================== KẾT THÚC HEADER (thanh trên cùng) ==================== -->