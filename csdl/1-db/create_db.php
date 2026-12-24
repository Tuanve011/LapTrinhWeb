<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname= "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost,$dbuser,$dbpassword);
    $conn->set_charset("utf8mb4");
    $sql = "CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 
    COLLATE utf8mb4_general_ci";
    $conn->query($sql);
    echo "Tao CSDL thanh cong";   
    $conn->close();

    } catch (mysqli_sql_exception $e){
     echo "loi: ". $e->getMessage();
    }

?>