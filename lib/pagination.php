<?php

function pagination($currentPage, $totalPages, $query = [])
{
    // Chỉ có 1 trang thì không cần phân trang
    if ($totalPages <= 1) {
        return '';
    }

    // Bỏ các bộ lọc đang để trống
    $query = array_filter($query, function ($value) {
        return $value !== '' && $value !== null;
    });

    // Tạo một nút phân trang, giữ nguyên bộ lọc
    $item = function ($page, $label, $class = '') use ($query) {
        $query['page'] = $page;
        $url = '?' . htmlspecialchars(http_build_query($query));

        return '<li class="page-item ' . $class . '">'
             . '<a class="page-link" href="' . $url . '">' . $label . '</a>'
             . '</li>';
    };

    $html = '<nav class="mt-4"><ul class="pagination justify-content-center flex-wrap">';

    // Nút trang trước
    $html .= $item(max(1, $currentPage - 1), '&laquo;', $currentPage <= 1 ? 'disabled' : '');

    // Các nút số trang
    for ($i = 1; $i <= $totalPages; $i++) {
        $html .= $item($i, $i, $i == $currentPage ? 'active' : '');
    }

    // Nút trang sau
    $html .= $item(min($totalPages, $currentPage + 1), '&raquo;', $currentPage >= $totalPages ? 'disabled' : '');

    $html .= '</ul></nav>';

    return $html;
}
