<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

// Verify CSRF token passed via GET
if(!verify_csrf_token($_GET['csrf'] ?? '')){
    header("Location: trash.php"); exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){ header("Location: trash.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM trash WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if($row){
    // delete any file in uploads/trash
    if(!empty($row['file_path'])){
        $parts = explode('/', $row['file_path']);
        $trashName = end($parts);
        $p = '../uploads/trash/'.$trashName;
        if(file_exists($p)){@unlink($p);}    
    }
    mysqli_query($conn, "DELETE FROM trash WHERE id=$id");
}

header("Location: trash.php?msg=".urlencode('Deleted permanently'));
exit();
?>