<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

// Verify CSRF token passed via GET
if(!verify_csrf_token($_GET['csrf'] ?? '')){
    header("Location: manage_gallery.php"); exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){ header("Location: manage_gallery.php"); exit(); }

// Soft-delete gallery item
$res = mysqli_query($conn, "SELECT * FROM gallery WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if($row){
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS trash (
        id INT AUTO_INCREMENT PRIMARY KEY,
        item_type VARCHAR(50) NOT NULL,
        item_id INT NOT NULL,
        title VARCHAR(255),
        file_path VARCHAR(500),
        meta JSON,
        deleted_at DATETIME,
        deleted_by VARCHAR(100)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    @mkdir('../uploads/trash', 0777, true);
    $meta = json_encode($row);
    $trashFile = null;
    if(!empty($row['image']) && file_exists('../uploads/gallery/'.$row['image'])){
        $trashFile = time().'_'.basename($row['image']);
        rename('../uploads/gallery/'.$row['image'], '../uploads/trash/'.$trashFile);
    }
    $file_path = $trashFile ? 'gallery/'.$trashFile : null;
    $title = mysqli_real_escape_string($conn, $row['title']);
    $now = date('Y-m-d H:i:s');
    $user = isset($_SESSION['admin']) ? $_SESSION['admin'] : 'admin';
    mysqli_query($conn, "INSERT INTO trash (item_type,item_id,title,file_path,meta,deleted_at,deleted_by) VALUES ('gallery',$id,'$title','".mysqli_real_escape_string($conn,$file_path)."','".mysqli_real_escape_string($conn,$meta)."','$now','".mysqli_real_escape_string($conn,$user)."')");
    mysqli_query($conn, "DELETE FROM gallery WHERE id=$id");
}

header("Location: manage_gallery.php"); exit();

?>
