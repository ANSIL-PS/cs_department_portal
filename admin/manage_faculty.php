<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../config/db.php");
include("../includes/csrf.php");
include("../includes/pagination.php");

$csrf_token = get_csrf_token();
$page = get_page_number();
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'id';
$sort_dir = isset($_GET['sort_dir']) ? $_GET['sort_dir'] : 'DESC';

$allowed_sorts = array('id', 'name', 'designation', 'email');
if(!in_array($sort_by, $allowed_sorts)) $sort_by = 'id';
if($sort_dir !== 'ASC' && $sort_dir !== 'DESC') $sort_dir = 'DESC';

if(isset($_POST['save']))
{
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "Security token invalid. Please try again.";
    } else {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $designation = mysqli_real_escape_string($conn, $_POST['designation']);
        $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
        $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        $photo = $_FILES['photo']['name'];
        $tmp = $_FILES['photo']['tmp_name'];

        $newName = time().'_'.$photo;

        move_uploaded_file(
            $tmp,
            "../uploads/faculty/".$newName
        );

        mysqli_query($conn,

        "INSERT INTO faculty(

        name,
        designation,
        qualification,
        specialization,
        email,
        photo

        )

        VALUES(

        '$name',
        '$designation',
        '$qualification',
        '$specialization',
        '$email',
        '$newName'

        )");

        $msg="Faculty Added Successfully";
    }
}

$search_name = isset($_GET['search_name']) ? mysqli_real_escape_string($conn, $_GET['search_name']) : '';
$search_designation = isset($_GET['search_designation']) ? mysqli_real_escape_string($conn, $_GET['search_designation']) : '';
$search_email = isset($_GET['search_email']) ? mysqli_real_escape_string($conn, $_GET['search_email']) : '';

$sql = "SELECT * FROM faculty WHERE 1=1";
if($search_name !== '') {
    $sql .= " AND name LIKE '%$search_name%'";
}
if($search_designation !== '') {
    $sql .= " AND designation LIKE '%$search_designation%'";
}
if($search_email !== '') {
    $sql .= " AND email LIKE '%$search_email%'";
}

$total_items = get_total_count($conn, $sql);
$total_pages = get_total_pages($total_items);

$sql .= " ORDER BY $sort_by $sort_dir";
$sql = build_pagination_query($sql, $page);

$list = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Faculty</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- Toast Notifications -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<div class="container mt-5">

<h2>Add Faculty</h2>

<?php
if(isset($msg))
{
echo "<div class='alert alert-success'>$msg</div>";
}
?>

<form method="POST" enctype="multipart/form-data" class="card p-4 mb-4">

<input
type="text"
name="name"
class="form-control mb-3"
placeholder="Faculty Name"
required>

<input
type="text"
name="designation"
class="form-control mb-3"
placeholder="Designation"
required>

<input
type="text"
name="qualification"
class="form-control mb-3"
placeholder="Qualification"
required>

<input
type="text"
name="specialization"
class="form-control mb-3"
placeholder="Specialization">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email">

<input
type="file"
name="photo"
class="form-control mb-3"
required>

<?php csrf_token_field(); ?>

<button
name="save"
class="btn btn-success">

Save Faculty

</button>

</form>

<div class="mb-3">
    <a href="export_faculty.php<?php echo '?search_name=' . urlencode($search_name) . '&search_designation=' . urlencode($search_designation) . '&search_email=' . urlencode($search_email); ?>" class="btn btn-info">Export to CSV</a>
    <a href="dashboard.php" class="btn btn-secondary ms-2">Back to Dashboard</a>
</div>

<form method="GET" class="row g-2 mb-4">
  <div class="col-md-4">
    <input type="text" name="search_name" value="<?php echo htmlspecialchars($search_name); ?>" class="form-control" placeholder="Search name">
  </div>
  <div class="col-md-4">
    <input type="text" name="search_designation" value="<?php echo htmlspecialchars($search_designation); ?>" class="form-control" placeholder="Search designation">
  </div>
  <div class="col-md-3">
    <input type="text" name="search_email" value="<?php echo htmlspecialchars($search_email); ?>" class="form-control" placeholder="Search email">
  </div>
  <div class="col-md-1 d-grid">
    <button type="submit" class="btn btn-outline-primary">Search</button>
  </div>
</form>

<form method="POST" action="bulk_delete.php" onsubmit="return confirm('Delete selected faculty?');">
    <input type="hidden" name="type" value="faculty">
    <?php csrf_token_field(); ?>
    <div class="container mt-4">
        <h3>Faculty Members</h3>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><input type="checkbox" id="select_all_faculty"></th>
                    <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'id', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'id' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">ID <?php if($sort_by === 'id') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
                    <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'name', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'name' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Name <?php if($sort_by === 'name') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
                    <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'designation', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'designation' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Designation <?php if($sort_by === 'designation') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
                    <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'email', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'email' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Email <?php if($sort_by === 'email') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($r = mysqli_fetch_assoc($list)) { ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?php echo $r['id']; ?>"></td>
                    <td><?php echo $r['id']; ?></td>
                    <td><?php echo htmlspecialchars($r['name']); ?></td>
                    <td><?php echo htmlspecialchars($r['designation']); ?></td>
                    <td><?php echo htmlspecialchars($r['email']); ?></td>
                    <td><img src="../uploads/faculty/<?php echo htmlspecialchars($r['photo']); ?>" alt="" width="80"></td>
                    <td>
                        <a href="edit_faculty.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_faculty.php?id=<?php echo $r['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Delete this faculty?');">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="mt-3">
            <button type="submit" class="btn btn-danger">Delete Selected</button>
        </div>
    </div>
</form>

<?php
$query_params = http_build_query(array(
    'search_name' => $search_name,
    'search_designation' => $search_designation,
    'search_email' => $search_email,
    'sort_by' => $sort_by,
    'sort_dir' => $sort_dir
));
echo generate_pagination_controls($page, $total_pages, $query_params);
?>

<div class="text-center mt-2 text-muted">
  <small>Showing <?php echo ($page - 1) * get_items_per_page() + 1; ?> - <?php echo min($page * get_items_per_page(), $total_items); ?> of <?php echo $total_items; ?> faculty members</small>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('select_all_faculty').addEventListener('change', function(e){
    const checked = e.target.checked;
    document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checked);
});

<?php if(isset($msg)){ ?>
const toast = new bootstrap.Toast(document.getElementById('successToast'));
document.getElementById('toastMessage').textContent = '<?php echo htmlspecialchars($msg); ?>';
toast.show();
<?php } ?>
</script>

</body>
</html>