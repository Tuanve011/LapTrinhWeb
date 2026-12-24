<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname= "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost,$dbuser,$dbpassword,$dbname);
    $conn->set_charset("utf8mb4");
    $sql = "CREATE TABLE IF NOT EXISTS NinhTuanVe_orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    receiver_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address VARCHAR(255) NOT NULL,
    note VARCHAR(500),
    payment_method VARCHAR(20) NOT NULL DEFAULT 'cod',
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    order_status TINYINT(1) NOT NULL DEFAULT 0,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES NinhTuanVe_users(user_id)
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $conn->query($sql); 
    echo "Tao bang thanh cong";
    $conn->close();
    } catch (mysqli_sql_exception $e){
     echo "loi: ". $e->getMessage();
    }

?>