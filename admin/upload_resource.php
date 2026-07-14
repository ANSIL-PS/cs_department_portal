<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

include("../config/db.php");
include("../includes/csrf.php");

if(isset($_POST['upload']))
{
    // verify CSRF token
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        header("Location: manage_resources.php?msg=Security token invalid"); exit();
    }
    $resource_type = $_POST['resource_type'];
    $course = $_POST['course'];
    $semester = $_POST['semester'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $file = $_FILES['file']['name'];

    $tmp = $_FILES['file']['tmp_name'];

    $ext = strtolower(
        pathinfo($file, PATHINFO_EXTENSION)
    );

    if($ext!="pdf")
    {
        die("Only PDF Allowed");
    }

    $newName =
        time().'_'.$file;

    if (!is_dir(__DIR__ . '/../uploads/resources')) {
        mkdir(__DIR__ . '/../uploads/resources', 0755, true);
    }

    move_uploaded_file(
        $tmp,
        "../uploads/resources/".$newName
    );

    mysqli_query($conn,
        "INSERT INTO resources(
            resource_type,
            course,
            semester,
            title,
            description,
            file_name
        ) VALUES (
            '$resource_type',
            '$course',
            '$semester',
            '$title',
            '$description',
            '$newName'
        )"
    );

    header("Location: manage_resources.php?msg=".urlencode('Upload successful'));
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Resource</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Upload Resource</h2>

<?php

if(isset($msg))
{
echo "<div class='alert alert-success'>$msg</div>";
}

?>

<form method="POST"
enctype="multipart/form-data">

<?php csrf_token_field(); ?>

<div class="mb-3">

<label>Resource Type</label>

<select
name="resource_type"
class="form-control">

<option>NOTE</option>

<option>LAB_MANUAL</option>

<option>LAB_PROGRAM</option>

<option>QUESTION_PAPER</option>

<option>FYUGP_DOCUMENT</option>

<option>SYLLABUS</option>

</select>

</div>

<div class="mb-3">

<label>Course</label>

<select
name="course"
class="form-control">

<option>BCA</option>

<option>B.Sc CS</option>

<option>FYUGP</option>

</select>

</div>

<div class="mb-3">

<label>Semester</label>

<select
name="semester"
class="form-control">

<?php

for($i=1;$i<=8;$i++)
{
echo "<option>$i</option>";
}

?>

</select>

</div>

<div class="mb-3">

<label>Title</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>PDF</label>

<input
type="file"
name="file"
class="form-control"
required>

</div>

<button
name="upload"
class="btn btn-primary">

Upload

</button>

</form>

</div>

</body>
</html>