<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
  $sql = "INSERT INTO NinhTuanVe_settings (setting_id, site_name, logo, email, phone, address)
            VALUES
            (1, 'Shop Đĩa Nhạc', 'logo.png', 'shop@example.com', '0900000000', 'TP. Hồ Chí Minh')";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>