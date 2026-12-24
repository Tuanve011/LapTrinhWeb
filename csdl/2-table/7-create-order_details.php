<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname= "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost,$dbuser,$dbpassword,$dbname);
    $conn->set_charset("utf8mb4");
    $sql = "CREATE TABLE IF NOT EXISTS NinhTuanVe_order_details (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(12,2) NOT NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES NinhTuanVe_orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES NinhTuanVe_products(product_id)
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $conn->query($sql); 
    echo "Tao bang thanh cong";
    $conn->close();
    } catch (mysqli_sql_exception $e){
     echo "loi: ". $e->getMessage();
    }

?>