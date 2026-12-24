<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname= "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost,$dbuser,$dbpassword,$dbname);
    $conn->set_charset("utf8mb4");
    $sql = "CREATE TABLE IF NOT EXISTS NinhTuanVe_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    trash TINYINT(1) DEFAULT 0,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status TINYINT(1) NOT NULL,
    phone VARCHAR(100) NULL,
    address VARCHAR(255) NULL,
    role TINYINT(1) NOT NULL DEFAULT 0,
    reset_token VARCHAR(64) NULL,
    reset_expires DATETIME NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $conn->query($sql);
    echo "Tao bang thanh cong";
    $conn->close();
    } catch (mysqli_sql_exception $e){
     echo "loi: ". $e->getMessage();
    }

?>