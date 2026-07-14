<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){ header("Location: manage_resources.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM resources WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if(!$row){ header("Location: manage_resources.php"); exit(); }

if(isset($_POST['save'])){
  if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
    header("Location: edit_resource.php?id=$id&msg=Security token invalid"); exit();
  }
    $resource_type = mysqli_real_escape_string($conn, $_POST['resource_type']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle optional file replacement
    if(isset($_FILES['file']) && $_FILES['file']['name'] != ''){
        $file = $_FILES['file']['name'];
        $tmp = $_FILES['file']['tmp_name'];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if($ext != 'pdf'){
            $err = 'Only PDF allowed for resource file.';
        } else {
            $newName = time().'_'.$file;
            if(move_uploaded_file($tmp, "../uploads/resources/".$newName)){
                // delete old file
                if(!empty($row['file_name']) && file_exists('../uploads/resources/'.$row['file_name'])){
                    @unlink('../uploads/resources/'.$row['file_name']);
                }
                mysqli_query($conn, "UPDATE resources SET file_name='$newName' WHERE id=$id");
            }
        }
    }

    mysqli_query($conn, "UPDATE resources SET resource_type='$resource_type', course='$course', semester='$semester', title='$title', description='$description' WHERE id=$id");
    header("Location: manage_resources.php?msg=".urlencode('Resource updated'));
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Resource</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Edit Resource</h2>
  <?php if(isset($err)) echo "<div class='alert alert-danger'>".htmlspecialchars($err)."</div>"; ?>
  <form method="POST" enctype="multipart/form-data">
    <?php csrf_token_field(); ?>
    <div class="mb-3">
      <label>Resource Type</label>
      <select name="resource_type" class="form-control">
        <option <?php if($row['resource_type']=='NOTE') echo 'selected'; ?>>NOTE</option>
        <option <?php if($row['resource_type']=='LAB_MANUAL') echo 'selected'; ?>>LAB_MANUAL</option>
        <option <?php if($row['resource_type']=='LAB_PROGRAM') echo 'selected'; ?>>LAB_PROGRAM</option>
        <option <?php if($row['resource_type']=='QUESTION_PAPER') echo 'selected'; ?>>QUESTION_PAPER</option>
        <option <?php if($row['resource_type']=='FYUGP_DOCUMENT') echo 'selected'; ?>>FYUGP_DOCUMENT</option>
        <option <?php if($row['resource_type']=='SYLLABUS') echo 'selected'; ?>>SYLLABUS</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Course</label>
      <select name="course" class="form-control">
        <option <?php if($row['course']=='BCA') echo 'selected'; ?>>BCA</option>
        <option <?php if($row['course']=='B.Sc CS') echo 'selected'; ?>>B.Sc CS</option>
        <option <?php if($row['course']=='FYUGP') echo 'selected'; ?>>FYUGP</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Semester</label>
      <select name="semester" class="form-control">
        <?php for($i=1;$i<=8;$i++){ ?>
          <option <?php if($row['semester']==$i) echo 'selected'; ?>><?php echo $i; ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control"><?php echo htmlspecialchars($row['description']); ?></textarea>
    </div>
    <div class="mb-3">
      <label>Replace PDF (optional)</label>
      <input type="file" name="file" class="form-control">
      <small class="text-muted">Current file: <?php echo htmlspecialchars($row['file_name']); ?></small>
    </div>
    <button name="save" class="btn btn-primary">Save Changes</button>
    <a href="manage_resources.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
</body>
</html>
