<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){ header("Location: manage_faculty.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM faculty WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if(!$row){ header("Location: manage_faculty.php"); exit(); }

if(isset($_POST['save'])){
  if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
    header("Location: edit_faculty.php?id=$id&msg=Security token invalid"); exit();
  }
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if(isset($_FILES['photo']) && $_FILES['photo']['name'] != ''){
        $photo = $_FILES['photo']['name'];
        $tmp = $_FILES['photo']['tmp_name'];
        $newName = time().'_'.$photo;
        if(move_uploaded_file($tmp, '../uploads/faculty/'.$newName)){
            if(!empty($row['photo']) && file_exists('../uploads/faculty/'.$row['photo'])){@unlink('../uploads/faculty/'.$row['photo']);}
            mysqli_query($conn, "UPDATE faculty SET photo='$newName' WHERE id=$id");
        }
    }

    mysqli_query($conn, "UPDATE faculty SET name='$name', designation='$designation', qualification='$qualification', specialization='$specialization', email='$email' WHERE id=$id");
    header("Location: manage_faculty.php"); exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Faculty</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Edit Faculty</h2>
  <form method="POST" enctype="multipart/form-data">
    <?php csrf_token_field(); ?>
    <input type="text" name="name" class="form-control mb-3" value="<?php echo htmlspecialchars($row['name']); ?>" required>
    <input type="text" name="designation" class="form-control mb-3" value="<?php echo htmlspecialchars($row['designation']); ?>" required>
    <input type="text" name="qualification" class="form-control mb-3" value="<?php echo htmlspecialchars($row['qualification']); ?>" required>
    <input type="text" name="specialization" class="form-control mb-3" value="<?php echo htmlspecialchars($row['specialization']); ?>">
    <input type="email" name="email" class="form-control mb-3" value="<?php echo htmlspecialchars($row['email']); ?>">
    <div class="mb-3">
      <label>Replace Photo (optional)</label>
      <input type="file" name="photo" class="form-control">
      <small class="text-muted">Current: <?php echo htmlspecialchars($row['photo']); ?></small>
    </div>
    <button name="save" class="btn btn-primary">Save</button>
    <a href="manage_faculty.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
</body>
</html>
