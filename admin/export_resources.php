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
if(isset($_GET['search_type']) && $_GET['search_type'] !== '') {
    $search_type = mysqli_real_escape_string($conn, $_GET['search_type']);
    $where_clause .= " AND resource_type='$search_type'";
}
if(isset($_GET['search_course']) && $_GET['search_course'] !== '') {
    $search_course = mysqli_real_escape_string($conn, $_GET['search_course']);
    $where_clause .= " AND course='$search_course'";
}
if(isset($_GET['search_semester']) && $_GET['search_semester'] !== '') {
    $search_semester = mysqli_real_escape_string($conn, $_GET['search_semester']);
    $where_clause .= " AND semester='$search_semester'";
}

$sql = "SELECT * FROM resources $where_clause ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

// Generate CSV
$filename = "resources_" . date('Y-m-d_H-i-s') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fputcsv($output, array('ID', 'Title', 'Type', 'Course', 'Semester', 'File Name', 'Uploaded At'));

while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, array(
        $row['id'],
        $row['title'],
        $row['resource_type'],
        $row['course'],
        $row['semester'],
        $row['file_name'],
        $row['created_at']
    ));
}

fclose($output);
exit();
?>
