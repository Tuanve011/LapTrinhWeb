<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname= "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost,$dbuser,$dbpassword,$dbname);
    $conn->set_charset("utf8mb4");
    $sql = "CREATE TABLE IF NOT EXISTS NinhTuanVe_products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    cat_id INT NOT NULL,
    brand_id INT NOT NULL,
    detail TEXT,
    summary VARCHAR(200),
    price FLOAT(10,2) NOT NULL,
    image VARCHAR(100),
    trash TINYINT(1) DEFAULT 0,
    status TINYINT(1) NOT NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_product_slug (slug),
    FOREIGN KEY (cat_id) REFERENCES NinhTuanVe_categories(cat_id),
    FOREIGN KEY (brand_id) REFERENCES NinhTuanVe_brands(brand_id)
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $conn->query($sql);
    echo "Tao bang thanh cong";
    $conn->close();
    } catch (mysqli_sql_exception $e){
     echo "loi: ". $e->getMessage();
    }

?>