<?php
// Pagination Helper Functions

function get_page_number() {
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    return max(1, $page);
}

function get_items_per_page() {
    return 10;
}

function get_offset($page) {
    return ($page - 1) * get_items_per_page();
}

function get_total_pages($total_items) {
    return ceil($total_items / get_items_per_page());
}

function build_pagination_query($sql, $page) {
    $offset = get_offset($page);
    $items_per_page = get_items_per_page();
    return $sql . " LIMIT $items_per_page OFFSET $offset";
}

function get_total_count($conn, $base_sql) {
    $count_sql = "SELECT COUNT(*) as total FROM (" . $base_sql . ") as count_query";
    $result = mysqli_query($conn, $count_sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}

function generate_pagination_controls($current_page, $total_pages, $query_params = '') {
    if ($total_pages <= 1) return '';
    
    $html = '<nav aria-label="Page navigation" class="mt-4"><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($current_page > 1) {
        $prev_url = '?' . $query_params . '&page=' . ($current_page - 1);
        $html .= '<li class="page-item"><a class="page-link" href="' . $prev_url . '">Previous</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $current_page) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $page_url = '?' . $query_params . '&page=' . $i;
            $html .= '<li class="page-item"><a class="page-link" href="' . $page_url . '">' . $i . '</a></li>';
        }
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $next_url = '?' . $query_params . '&page=' . ($current_page + 1);
        $html .= '<li class="page-item"><a class="page-link" href="' . $next_url . '">Next</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}
?>
