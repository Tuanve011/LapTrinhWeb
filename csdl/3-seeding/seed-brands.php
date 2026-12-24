<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";

try {
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
    $conn->set_charset("utf8mb4");

 $sql = "INSERT INTO NinhTuanVe_brands (brand_name, slug, trash, status)
            VALUES
            ('Universal Music Group', 'universal-music-group', 0, 1),
            ('Sony Music Entertainment', 'sony-music-entertainment', 0, 1),
            ('Warner Music Group', 'warner-music-group', 0, 1),
            ('M-TP Entertainment', 'm-tp-entertainment', 0, 1),
            ('HYBE', 'hybe', 0, 1),
            ('SM Entertainment', 'sm-entertainment', 0, 1),
            ('YG Entertainment', 'yg-entertainment', 0, 1),
            ('JYP Entertainment', 'jyp-entertainment', 0, 1)";
    $conn->query($sql);
    echo "Đã thêm " . $conn->affected_rows . " dòng";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
?>