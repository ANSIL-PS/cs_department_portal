<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../config/db.php");

// Build WHERE clause from search parameters
$where_clause = "WHERE 1=1";
if(isset($_GET['search_title']) && $_GET['search_title'] !== '') {
    $search_title = mysqli_real_escape_string($conn, $_GET['search_title']);
    $where_clause .= " AND title LIKE '%$search_title%'";
}
if(isset($_GET['search_description']) && $_GET['search_description'] !== '') {
    $search_description = mysqli_real_escape_string($conn, $_GET['search_description']);
    $where_clause .= " AND description LIKE '%$search_description%'";
}

$sql = "SELECT * FROM gallery $where_clause ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

// Generate CSV
$filename = "gallery_" . date('Y-m-d_H-i-s') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Title', 'Description', 'Image', 'Uploaded At'));

while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, array(
        $row['id'],
        $row['title'],
        $row['description'],
        $row['image'],
        $row['created_at'] ?? 'N/A'
    ));
}

fclose($output);
exit();
?>
