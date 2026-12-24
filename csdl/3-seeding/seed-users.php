<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
    $mk = password_hash("123456", PASSWORD_DEFAULT);
    $sql = "INSERT INTO NinhTuanVe_users (user_id, full_name, email, password, phone, address, role, status)
            VALUES
            (1, 'Quản trị viên', 'admin@example.com', '$mk', '0900000001', 'TP. Hồ Chí Minh', 1, 1),
            (2, 'Nguyễn Văn An', 'an@example.com', '$mk', '0900000002', 'TP. Hồ Chí Minh', 0, 1),
            (3, 'Trần Thị Bình', 'binh@example.com', '$mk', '0900000003', 'Hà Nội', 0, 1),
            (4, 'Lê Minh Châu', 'chau@example.com', '$mk', '0900000004', 'Đà Nẵng', 0, 1),
            (5, 'Phạm Quốc Dũng', 'dung@example.com', '$mk', '0900000005', 'Cần Thơ', 0, 1)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>