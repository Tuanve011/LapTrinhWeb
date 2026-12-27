<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VE MUSIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --ink: #15121f; --paper: #f6f1e8; --rose: #d6245f; --rose-dark: #b01a4c; --amber: #ffc24b; }
        body { background: var(--paper); color: var(--ink); }
        .site-nav { background: var(--ink); }
        .site-nav .nav-link.active { color: var(--amber); }
        .card, .list-group { border-radius: 1rem; overflow: hidden; }
        .btn-primary { --bs-btn-bg: var(--rose); --bs-btn-border-color: var(--rose);
            --bs-btn-hover-bg: var(--rose-dark); --bs-btn-hover-border-color: var(--rose-dark);
            --bs-btn-active-bg: var(--rose-dark); --bs-btn-active-border-color: var(--rose-dark); }
        .btn-outline-primary { --bs-btn-color: var(--rose); --bs-btn-border-color: var(--rose);
            --bs-btn-hover-bg: var(--rose); --bs-btn-hover-border-color: var(--rose);
            --bs-btn-active-bg: var(--rose); --bs-btn-active-border-color: var(--rose); }
        .list-group { --bs-list-group-active-bg: var(--ink); --bs-list-group-active-border-color: var(--ink); }
        .text-danger { color: var(--rose) !important; }
        .site-footer { background: var(--ink); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark site-nav py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/"><i class="bi bi-vinyl-fill me-2"></i>VE MUSIC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/products">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Giới thiệu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Liên hệ</a></li>
                </ul>
            </div>
        </div>
    </nav>