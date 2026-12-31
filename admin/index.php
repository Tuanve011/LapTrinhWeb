<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($path) {
    case '/admin/':
        require 'admin/views/dashboard.php';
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
        require 'admin/views/products/trash.php';
        break;

    default:
        http_response_code(404);
        require 'views/404.php';
        break;
}