<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0) { header("Location: manage_gallery.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM gallery WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if(!$row){ header("Location: manage_gallery.php"); exit(); }

if(isset($_POST['save'])){
  if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
    header("Location: edit_gallery.php?id=$id&msg=Security token invalid"); exit();
  }
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $newName = time().'_'.$image;
        if(move_uploaded_file($tmp, '../uploads/gallery/'.$newName)){
            if(!empty($row['image']) && file_exists('../uploads/gallery/'.$row['image'])){@unlink('../uploads/gallery/'.$row['image']);}
            mysqli_query($conn, "UPDATE gallery SET image='$newName' WHERE id=$id");
        }
    }

    mysqli_query($conn, "UPDATE gallery SET title='$title', description='$description' WHERE id=$id");
    header("Location: manage_gallery.php"); exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Gallery Image</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Edit Image</h2>
  <form method="POST" enctype="multipart/form-data">
    <?php csrf_token_field(); ?>
    <input type="text" name="title" class="form-control mb-3" value="<?php echo htmlspecialchars($row['title']); ?>" required>
    <textarea name="description" class="form-control mb-3"><?php echo htmlspecialchars($row['description']); ?></textarea>
    <div class="mb-3">
      <label>Replace Image (optional)</label>
      <input type="file" name="image" class="form-control">
      <small class="text-muted">Current: <?php echo htmlspecialchars($row['image']); ?></small>
    </div>
    <button name="save" class="btn btn-primary">Save</button>
    <a href="manage_gallery.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
</body>
</html>
