<?php
require_once "lib/db.php";
require_once "config/config.php";
$path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

switch($path){
    case '/':
        require 'views/home.php';
        break;
    case '/products':
        require 'views/products/index.php';
        break;
    default:
    if(str_starts_with($path,'/products/')){
        $slug = basename($path);
        require 'views/products/show.php';
        break;
    }
    if(str_starts_with($path,'/admin/')){
        $slug = basename($path);
        require 'admin/index.php';
        break;
    }
    http_response_code(404);
    require 'views/404.php';
    break;
}
?>