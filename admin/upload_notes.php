<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

include("../config/db.php");
include("../includes/csrf.php");
// Drive config (optional)
$driveConfig = require __DIR__ . '/../config/drive.php';

if(isset($_POST['upload']))
{
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        header("Location: upload_notes.php?msg=Security token invalid"); exit();
    }
    $course = $_POST['course'];
    $semester = $_POST['semester'];
    $title = $_POST['title'];

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    if (!is_dir(__DIR__ . '/../uploads/notes')) {
        mkdir(__DIR__ . '/../uploads/notes', 0755, true);
    }

    move_uploaded_file(
        $tmp,
        "../uploads/notes/".$file
    );

    // If requested by user, attempt to upload to Google Drive via the official client
    $uploadToDrive = isset($_POST['upload_to_drive']) && $_POST['upload_to_drive'] === '1';
    if ($uploadToDrive) {
        $localPath = __DIR__ . '/../uploads/notes/' . $file;
        if (!file_exists($driveConfig['service_account_json'])) {
            $drive_msg = 'Drive service account JSON not found. Please place it at: ' . $driveConfig['service_account_json'];
        } else if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
            $drive_msg = 'Composer dependencies missing. Run `composer require google/apiclient` in project root.';
        } else {
            require_once __DIR__ . '/../vendor/autoload.php';
            try {
                $client = new Google_Client();
                $client->setAuthConfig($driveConfig['service_account_json']);
                $client->setScopes([Google_Service_Drive::DRIVE_FILE]);
                $service = new Google_Service_Drive($client);

                $fileMetadata = new Google_Service_Drive_DriveFile([
                    'name' => $file,
                    'parents' => [$driveConfig['drive_folder_id']]
                ]);

                $content = file_get_contents($localPath);
                $mime = mime_content_type($localPath) ?: 'application/octet-stream';

                $createdFile = $service->files->create($fileMetadata, [
                    'data' => $content,
                    'mimeType' => $mime,
                    'uploadType' => 'multipart',
                    'fields' => 'id'
                ]);

                $drive_msg = 'Uploaded to Drive (file id: ' . $createdFile->id . ')';
            } catch (Exception $e) {
                $drive_msg = 'Drive upload error: ' . $e->getMessage();
            }
        }
    } else {
        $drive_msg = 'Drive upload not requested.';
    }

    mysqli_query($conn,
    "INSERT INTO notes(
        course,
        semester,
        title,
        file_name
    ) VALUES(
        '$course',
        '$semester',
        '$title',
        '$file'
    )");

    $success="Note Uploaded Successfully";
    if (!empty($drive_msg)) $success .= " — " . $drive_msg;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Notes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Upload Notes</h2>

<?php
if(isset($success))
{
echo "<div class='alert alert-success'>$success</div>";
}
?>

<form method="POST" enctype="multipart/form-data">

<?php csrf_token_field(); ?>

<div class="mb-3">

<label>Course</label>

<select name="course" class="form-control">

<option>BCA</option>

<option>B.Sc CS</option>

</select>

</div>

<div class="mb-3">

<label>Semester</label>

<select name="semester" class="form-control">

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

<label>PDF File</label>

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