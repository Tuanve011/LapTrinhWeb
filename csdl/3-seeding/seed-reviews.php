<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
  $sql = "INSERT INTO NinhTuanVe_reviews (user_id, product_id, rating, comment, status)
            VALUES
            (2, 1, 5, 'Đĩa đẹp, âm thanh tốt', 1),
            (2, 26, 4, 'Giao hàng nhanh', 1)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>