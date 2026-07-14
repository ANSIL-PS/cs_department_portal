<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

// Verify CSRF token
if(!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    header("Location: dashboard.php?msg=Security token invalid");
    exit();
}

$allowed = ['resources','gallery','faculty','notices'];
$type = isset($_POST['type']) ? $_POST['type'] : '';
$ids = isset($_POST['ids']) && is_array($_POST['ids']) ? $_POST['ids'] : [];

if(!in_array($type, $allowed) || empty($ids)){
    header("Location: dashboard.php"); exit();
}

// sanitize ids
$ids = array_map('intval', $ids);

// Ensure trash table exists
$createTrash = "CREATE TABLE IF NOT EXISTS trash (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_type VARCHAR(50) NOT NULL,
    item_id INT NOT NULL,
    title VARCHAR(255),
    file_path VARCHAR(500),
    meta JSON,
    deleted_at DATETIME,
    deleted_by VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($conn, $createTrash);

@mkdir('../uploads/trash', 0777, true);

if($type === 'resources'){
    foreach($ids as $id){
        $resQ = mysqli_query($conn, "SELECT * FROM resources WHERE id=$id");
        $r = mysqli_fetch_assoc($resQ);
        if($r){
            $meta = json_encode($r);
            $trashFile = null;
            if(!empty($r['file_name']) && file_exists('../uploads/resources/'.$r['file_name'])){
                $trashFile = time().'_'.basename($r['file_name']);
                rename('../uploads/resources/'.$r['file_name'], '../uploads/trash/'.$trashFile);
            }
            $file_path = $trashFile ? 'resources/'.$trashFile : null;
            $title = mysqli_real_escape_string($conn, $r['title']);
            $now = date('Y-m-d H:i:s');
            $user = isset($_SESSION['admin']) ? $_SESSION['admin'] : 'admin';
            $ins = mysqli_query($conn, "INSERT INTO trash (item_type,item_id,title,file_path,meta,deleted_at,deleted_by) VALUES ('resources',$id,'$title',".($file_path?"'".mysqli_real_escape_string($conn,$file_path)."'":'NULL').",'".mysqli_real_escape_string($conn,$meta)."','$now','".mysqli_real_escape_string($conn,$user)."')");
            mysqli_query($conn, "DELETE FROM resources WHERE id=$id");
        }
    }
    header("Location: manage_resources.php?msg=".urlencode('Moved selected resources to Trash'));
    exit();
}

if($type === 'gallery'){
    foreach($ids as $id){
        $resQ = mysqli_query($conn, "SELECT * FROM gallery WHERE id=$id");
        $r = mysqli_fetch_assoc($resQ);
        if($r){
            $meta = json_encode($r);
            $trashFile = null;
            if(!empty($r['image']) && file_exists('../uploads/gallery/'.$r['image'])){
                $trashFile = time().'_'.basename($r['image']);
                rename('../uploads/gallery/'.$r['image'], '../uploads/trash/'.$trashFile);
            }
            $file_path = $trashFile ? 'gallery/'.$trashFile : null;
            $title = mysqli_real_escape_string($conn, $r['title']);
            $now = date('Y-m-d H:i:s');
            $user = isset($_SESSION['admin']) ? $_SESSION['admin'] : 'admin';
            mysqli_query($conn, "INSERT INTO trash (item_type,item_id,title,file_path,meta,deleted_at,deleted_by) VALUES ('gallery',$id,'$title','".mysqli_real_escape_string($conn,$file_path)."','".mysqli_real_escape_string($conn,$meta)."','$now','".mysqli_real_escape_string($conn,$user)."')");
            mysqli_query($conn, "DELETE FROM gallery WHERE id=$id");
        }
    }
    header("Location: manage_gallery.php"); exit();
}

if($type === 'faculty'){
    foreach($ids as $id){
        $resQ = mysqli_query($conn, "SELECT * FROM faculty WHERE id=$id");
        $r = mysqli_fetch_assoc($resQ);
        if($r){
            $meta = json_encode($r);
            $trashFile = null;
            if(!empty($r['photo']) && file_exists('../uploads/faculty/'.$r['photo'])){
                $trashFile = time().'_'.basename($r['photo']);
                rename('../uploads/faculty/'.$r['photo'], '../uploads/trash/'.$trashFile);
            }
            $file_path = $trashFile ? 'faculty/'.$trashFile : null;
            $title = mysqli_real_escape_string($conn, $r['name']);
            $now = date('Y-m-d H:i:s');
            $user = isset($_SESSION['admin']) ? $_SESSION['admin'] : 'admin';
            mysqli_query($conn, "INSERT INTO trash (item_type,item_id,title,file_path,meta,deleted_at,deleted_by) VALUES ('faculty',$id,'$title','".mysqli_real_escape_string($conn,$file_path)."','".mysqli_real_escape_string($conn,$meta)."','$now','".mysqli_real_escape_string($conn,$user)."')");
            mysqli_query($conn, "DELETE FROM faculty WHERE id=$id");
        }
    }
    header("Location: manage_faculty.php"); exit();
}

if($type === 'notices'){
    foreach($ids as $id){
        $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM notices WHERE id=$id"));
        if($r){
            $meta = json_encode($r);
            $title = mysqli_real_escape_string($conn, $r['title']);
            $now = date('Y-m-d H:i:s');
            $user = isset($_SESSION['admin']) ? $_SESSION['admin'] : 'admin';
            mysqli_query($conn, "INSERT INTO trash (item_type,item_id,title,file_path,meta,deleted_at,deleted_by) VALUES ('notices',$id,'$title',NULL,'".mysqli_real_escape_string($conn,$meta)."','$now','".mysqli_real_escape_string($conn,$user)."')");
            mysqli_query($conn, "DELETE FROM notices WHERE id=$id");
        }
    }
    header("Location: manage_notices.php"); exit();
}

header("Location: dashboard.php");
exit();

?>
