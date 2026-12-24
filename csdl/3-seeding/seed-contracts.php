<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
  $sql = "INSERT INTO NinhTuanVe_contacts (name, email, subject, message, status)
            VALUES
            ('Nguyễn Văn An', 'an@example.com', 'Hỏi về đơn hàng', 'Khi nào đơn của tôi được giao?', 1),
            ('Trần Thị Bình', 'binh@example.com', 'Hỏi sản phẩm', 'Shop còn đĩa K-Pop không?', 0)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>