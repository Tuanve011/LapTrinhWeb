<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($path) {
    case '/admin/':
        require 'admin/views/products/dashboard.php';
        break;

    case '/admin/products':
        require 'admin/views/products/index.php';
        break;

    case '/admin/products/add':
        require 'admin/views/products/add.php';
        break;

    case '/admin/products/edit':
        require 'admin/views/products/edit.php';
        break;

    case '/admin/products/trash':
        require 'admin/views/products/trash.php';  // tu so 23 tro ve 1 la cua san pham
        break;


    case '/admin/categories':                     // tu so 23 tro ve 1 la cua danh muc
        require 'admin/views/categories/index.php';
        break;

    case '/admin/categories/add':
        require 'admin/views/categories/add.php';
        break;

    case '/admin/categories/edit':
        require 'admin/views/categories/edit.php';
        break;

    case '/admin/categories/trash':
        require 'admin/views/categories/trash.php';
        break;

    case '/admin/brands':
        require 'admin/views/brands/index.php';
        break;

    case '/admin/posts':
        require 'admin/views/posts/index.php';
        break;

    case '/admin/orders':
        require 'admin/views/orders/index.php';
        break;

    case '/admin/users':
        require 'admin/views/users/index.php';
        break;

    case '/admin/reviews':
        require 'admin/views/reviews/index.php';
        break;

    case '/admin/contacts':
        require 'admin/views/contacts/index.php';
        break;

    case '/admin/settings':
        require 'admin/views/settings/index.php';
        break;

    default:
        http_response_code(404);
        require 'views/404.php';
        break;
}