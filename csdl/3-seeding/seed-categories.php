<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
    $conn->set_charset("utf8mb4");
    $sql = "INSERT INTO NinhTuanVe_categories (cat_name, slug, trash, status)
            VALUES
            ('V-Pop', 'v-pop', 0, 1),
            ('US-UK', 'us-uk', 0, 1),
            ('K-Pop', 'k-pop', 0, 1),
            ('C-Pop', 'c-pop', 0, 1),
            ('Rap / Hip-hop', 'rap-hip-hop', 0, 1),
            ('R&B / Soul', 'rnb-soul', 0, 1),
            ('Ballad', 'ballad', 0, 1),
            ('EDM', 'edm', 0, 1),
            ('Indie', 'indie', 0, 1),
            ('Lofi / Chill', 'lofi-chill', 0, 1)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>