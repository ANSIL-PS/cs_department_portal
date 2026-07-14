<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){ header("Location: manage_notices.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM notices WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if(!$row){ header("Location: manage_notices.php"); exit(); }

if(isset($_POST['save'])){
  if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
    header("Location: edit_notice.php?id=$id&msg=Security token invalid"); exit();
  }
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    mysqli_query($conn, "UPDATE notices SET title='$title', description='$description' WHERE id=$id");
    header("Location: manage_notices.php"); exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Notice</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Edit Notice</h2>
  <form method="POST">
    <?php csrf_token_field(); ?>
    <input type="text" name="title" class="form-control mb-3" value="<?php echo htmlspecialchars($row['title']); ?>" required>
    <textarea name="description" class="form-control mb-3" rows="6"><?php echo htmlspecialchars($row['description']); ?></textarea>
    <button name="save" class="btn btn-primary">Save</button>
    <a href="manage_notices.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
</body>
</html>
