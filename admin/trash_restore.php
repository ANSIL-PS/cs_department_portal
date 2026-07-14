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
if(!$row){ header("Location: trash.php"); exit(); }

$meta = json_decode($row['meta'], true);
$type = $row['item_type'];

// restore based on type
if($type == 'resources'){
    // move file back
    $restoredFile = null;
    if(!empty($row['file_path'])){
        $parts = explode('/', $row['file_path']);
        $trashName = end($parts);
        $origName = isset($meta['file_name']) ? $meta['file_name'] : $trashName;
        $src = '../uploads/trash/'.$trashName;
        $dest = '../uploads/resources/'.$origName;
        if(file_exists($src)){
            if(file_exists($dest)){
                $dest = '../uploads/resources/'.time().'_'.$origName;
            }
            rename($src, $dest);
            $restoredFile = basename($dest);
        }
    }
    // insert row back
    $resource_type = mysqli_real_escape_string($conn, $meta['resource_type']);
    $course = mysqli_real_escape_string($conn, $meta['course']);
    $semester = mysqli_real_escape_string($conn, $meta['semester']);
    $title = mysqli_real_escape_string($conn, $meta['title']);
    $description = mysqli_real_escape_string($conn, $meta['description']);
    $fileNameToInsert = $restoredFile ? $restoredFile : (isset($meta['file_name'])?mysqli_real_escape_string($conn,$meta['file_name']):'');
    mysqli_query($conn, "INSERT INTO resources (resource_type,course,semester,title,description,file_name) VALUES ('$resource_type','$course','$semester','$title','$description','$fileNameToInsert')");
    mysqli_query($conn, "DELETE FROM trash WHERE id=$id");
    header("Location: trash.php?msg=".urlencode('Resource restored'));
    exit();
}

if($type == 'gallery'){
    $restoredFile = null;
    if(!empty($row['file_path'])){
        $parts = explode('/', $row['file_path']);
        $trashName = end($parts);
        $origName = isset($meta['image']) ? $meta['image'] : $trashName;
        $src = '../uploads/trash/'.$trashName;
        $dest = '../uploads/gallery/'.$origName;
        if(file_exists($src)){
            if(file_exists($dest)){
                $dest = '../uploads/gallery/'.time().'_'.$origName;
            }
            rename($src, $dest);
            $restoredFile = basename($dest);
        }
    }
    $title = mysqli_real_escape_string($conn, $meta['title']);
    $description = mysqli_real_escape_string($conn, $meta['description']);
    $fileNameToInsert = $restoredFile ? $restoredFile : (isset($meta['image'])?mysqli_real_escape_string($conn,$meta['image']):'');
    mysqli_query($conn, "INSERT INTO gallery (title,description,image) VALUES ('$title','$description','$fileNameToInsert')");
    mysqli_query($conn, "DELETE FROM trash WHERE id=$id");
    header("Location: trash.php?msg=".urlencode('Gallery item restored'));
    exit();
}

if($type == 'faculty'){
    $restoredFile = null;
    if(!empty($row['file_path'])){
        $parts = explode('/', $row['file_path']);
        $trashName = end($parts);
        $origName = isset($meta['photo']) ? $meta['photo'] : $trashName;
        $src = '../uploads/trash/'.$trashName;
        $dest = '../uploads/faculty/'.$origName;
        if(file_exists($src)){
            if(file_exists($dest)){
                $dest = '../uploads/faculty/'.time().'_'.$origName;
            }
            rename($src, $dest);
            $restoredFile = basename($dest);
        }
    }
    $name = mysqli_real_escape_string($conn, $meta['name']);
    $designation = mysqli_real_escape_string($conn, $meta['designation']);
    $qualification = mysqli_real_escape_string($conn, $meta['qualification']);
    $specialization = mysqli_real_escape_string($conn, $meta['specialization']);
    $email = mysqli_real_escape_string($conn, $meta['email']);
    $fileNameToInsert = $restoredFile ? $restoredFile : (isset($meta['photo'])?mysqli_real_escape_string($conn,$meta['photo']):'');
    mysqli_query($conn, "INSERT INTO faculty (name,designation,qualification,specialization,email,photo) VALUES ('$name','$designation','$qualification','$specialization','$email','$fileNameToInsert')");
    mysqli_query($conn, "DELETE FROM trash WHERE id=$id");
    header("Location: trash.php?msg=".urlencode('Faculty restored'));
    exit();
}

if($type == 'notices'){
    $title = mysqli_real_escape_string($conn, $meta['title']);
    $description = mysqli_real_escape_string($conn, $meta['description']);
    mysqli_query($conn, "INSERT INTO notices (title,description) VALUES ('$title','$description')");
    mysqli_query($conn, "DELETE FROM trash WHERE id=$id");
    header("Location: trash.php?msg=".urlencode('Notice restored'));
    exit();
}

header("Location: trash.php");
exit();
?>