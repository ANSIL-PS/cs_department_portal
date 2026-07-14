<?php

include("auth.php");
require_admin();

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fa;
}

.dashboard-card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    transition:.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.header{
    background:#002b7f;
    color:white;
    padding:20px;
}

</style>

</head>

<body>

<div class="header">
    <div class="container">
        <h2>Department Admin Dashboard</h2>
        <p>Welcome, <?php echo $_SESSION['admin']; ?></p>
    </div>
</div>

<div class="container mt-5">

<div class="row g-4">

<!-- Faculty -->

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body text-center">

<h4>👨‍🏫 Faculty</h4>

<p>
Add, Edit and Manage Faculty Details.
</p>

<a href="manage_faculty.php"
class="btn btn-success">

Open

</a>

</div>

</div>

</div>

<!-- Notices -->

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body text-center">

<h4>📢 Notices</h4>

<p>
Create and Manage Department Notices.
</p>

<a href="manage_notices.php"
class="btn btn-warning">

Open

</a>

</div>

</div>

</div>

<!-- Gallery -->

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body text-center">

<h4>🖼 Gallery</h4>

<p>
Upload Department Events and Photos.
</p>

<a href="manage_gallery.php"
class="btn btn-info">

Open

</a>

</div>

</div>

</div>

<!-- Logout -->

<div class="col-md-4">

<div class="card dashboard-card">

<div class="card-body text-center">

<h4>🚪 Logout</h4>

<p>
Securely Logout from Admin Panel.
</p>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</div>
</div>

</body>
</html>