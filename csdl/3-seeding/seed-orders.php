<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
   $sql = "INSERT INTO NinhTuanVe_orders (order_id, user_id, receiver_name, phone, address, note, payment_method, order_status)
            VALUES
            (1, 2, 'Nguyễn Văn An', '0900000002', 'TP. Hồ Chí Minh', 'Giao giờ hành chính', 'cod', 3),
            (2, 3, 'Trần Thị Bình', '0900000003', 'Hà Nội', NULL, 'bank', 2),
            (3, 4, 'Lê Minh Châu', '0900000004', 'Đà Nẵng', NULL, 'cod', 0),
            (4, 5, 'Phạm Quốc Dũng', '0900000005', 'Cần Thơ', 'Gọi trước khi giao', 'cod', 4),
            (5, 2, 'Nguyễn Văn An', '0900000002', 'TP. Hồ Chí Minh', NULL, 'bank', 1)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>