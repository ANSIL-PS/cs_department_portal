<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../config/db.php");

// Build WHERE clause from search parameters
$where_clause = "WHERE 1=1";
if(isset($_GET['search_name']) && $_GET['search_name'] !== '') {
    $search_name = mysqli_real_escape_string($conn, $_GET['search_name']);
    $where_clause .= " AND name LIKE '%$search_name%'";
}
if(isset($_GET['search_designation']) && $_GET['search_designation'] !== '') {
    $search_designation = mysqli_real_escape_string($conn, $_GET['search_designation']);
    $where_clause .= " AND designation LIKE '%$search_designation%'";
}
if(isset($_GET['search_email']) && $_GET['search_email'] !== '') {
    $search_email = mysqli_real_escape_string($conn, $_GET['search_email']);
    $where_clause .= " AND email LIKE '%$search_email%'";
}

$sql = "SELECT * FROM faculty $where_clause ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

// Generate CSV
$filename = "faculty_" . date('Y-m-d_H-i-s') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Name', 'Designation', 'Qualification', 'Specialization', 'Email', 'Photo', 'Added At'));

while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, array(
        $row['id'],
        $row['name'],
        $row['designation'],
        $row['qualification'],
        $row['specialization'],
        $row['email'],
        $row['photo'],
        $row['created_at'] ?? 'N/A'
    ));
}

fclose($output);
exit();
?>
