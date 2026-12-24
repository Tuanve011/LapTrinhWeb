<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "NinhTuanVe_2125110195";
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);
   $sql = "INSERT INTO NinhTuanVe_posts (post_id, title, slug, summary, content, image, type, trash, status)
            VALUES
            (1, 'Cách bảo quản đĩa CD', 'cach-bao-quan-dia-cd', 'Mẹo giữ đĩa bền lâu', 'Cầm đĩa ở viền ngoài, cất trong hộp và tránh ánh nắng trực tiếp.', 'post-1.png', 'post', 0, 1),
            (2, 'V-Pop cho người mới nghe', 'v-pop-cho-nguoi-moi-nghe', 'Gợi ý chọn đĩa V-Pop', 'Hãy bắt đầu với các đĩa tuyển chọn để tìm phong cách bạn thích.', 'post-2.png', 'post', 0, 1),
            (3, 'Góc nghe nhạc Lofi', 'goc-nghe-nhac-lofi', 'Nhạc nhẹ khi học bài', 'Lofi có tiết tấu chậm, phù hợp để nghe khi học và làm việc.', 'post-3.png', 'post', 0, 1),
            (4, 'Giới thiệu', 'gioi-thieu', 'Về cửa hàng', 'Cửa hàng đĩa nhạc với nhiều thể loại từ V-Pop đến Lofi.', NULL, 'page', 0, 1),
            (5, 'Chính sách đổi trả', 'chinh-sach-doi-tra', 'Quy định đổi trả', 'Đổi trả trong 7 ngày nếu đĩa bị lỗi do sản xuất.', NULL, 'page', 0, 1)";
    $conn->query($sql);
    echo "Them du lieu thanh cong";
    $conn->close();
} catch (mysqli_sql_exception $e) {
    echo "loi: " . $e->getMessage();
}
?>