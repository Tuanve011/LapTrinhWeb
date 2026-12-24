<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
  $sql = "INSERT INTO NinhTuanVe_order_details (detail_id, order_id, product_id, quantity, price)
            VALUES
            (1, 1, 1, 2, 155000),
            (2, 1, 26, 1, 155000),
            (3, 2, 51, 1, 155000),
            (4, 2, 76, 2, 155000),
            (5, 3, 101, 1, 155000),
            (6, 4, 151, 3, 155000),
            (7, 5, 201, 1, 155000),
            (8, 5, 226, 1, 155000)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>