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

$allowed_sorts = array('id', 'title', 'description');
if(!in_array($sort_by, $allowed_sorts)) $sort_by = 'id';
if($sort_dir !== 'ASC' && $sort_dir !== 'DESC') $sort_dir = 'DESC';

if(isset($_POST['save']))
{
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "Security token invalid. Please try again.";
    } else {
        $title = mysqli_real_escape_string($conn,$_POST['title']);
        $description = mysqli_real_escape_string($conn,$_POST['description']);

        mysqli_query($conn,
        "INSERT INTO notices(title,description)
        VALUES('$title','$description')");

        $msg="Notice Added Successfully";
    }
}

$search_title = isset($_GET['search_title']) ? mysqli_real_escape_string($conn, $_GET['search_title']) : '';
$search_description = isset($_GET['search_description']) ? mysqli_real_escape_string($conn, $_GET['search_description']) : '';

$sql = "SELECT * FROM notices WHERE 1=1";
if($search_title !== '') {
    $sql .= " AND title LIKE '%$search_title%'";
}
if($search_description !== '') {
    $sql .= " AND description LIKE '%$search_description%'";
}

$total_items = get_total_count($conn, $sql);
$total_pages = get_total_pages($total_items);

$sql .= " ORDER BY $sort_by $sort_dir";
$sql = build_pagination_query($sql, $page);

$result = mysqli_query($conn, $sql);


?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Notices</title>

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

<h2>Manage Notices</h2>

<?php
if(isset($msg))
{
echo "<div class='alert alert-success'>$msg</div>";
}
?>

<div class="card p-4 mb-4">

<form method="POST">

<input
type="text"
name="title"
class="form-control mb-3"
placeholder="Notice Title"
required>

<textarea
name="description"
class="form-control mb-3"
rows="5"
placeholder="Notice Description"
required></textarea>

<?php csrf_token_field(); ?>

<button
name="save"
class="btn btn-primary">

Publish Notice

</button>

</form>

</div>

<div class="mb-3">
    <a href="export_notices.php<?php echo '?search_title=' . urlencode($search_title) . '&search_description=' . urlencode($search_description); ?>" class="btn btn-info">Export to CSV</a>
    <a href="dashboard.php" class="btn btn-secondary ms-2">Back to Dashboard</a>
</div>

<form method="GET" class="row g-2 mb-4">
  <div class="col-md-5">
    <input type="text" name="search_title" value="<?php echo htmlspecialchars($search_title); ?>" class="form-control" placeholder="Search title">
  </div>
  <div class="col-md-5">
    <input type="text" name="search_description" value="<?php echo htmlspecialchars($search_description); ?>" class="form-control" placeholder="Search description">
  </div>
  <div class="col-md-2 d-grid">
    <button type="submit" class="btn btn-outline-primary">Search</button>
  </div>
</form>

<h3>Published Notices</h3>

<form method="POST" action="bulk_delete.php" onsubmit="return confirm('Delete selected notices?');">
    <input type="hidden" name="type" value="notices">
    <?php csrf_token_field(); ?>
    <table class="table table-bordered">
        <tr>
            <th><input type="checkbox" id="select_all_notices"></th>
            <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'id', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'id' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">ID <?php if($sort_by === 'id') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
            <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'title', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'title' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Title <?php if($sort_by === 'title') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php while($row=mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><input type="checkbox" name="ids[]" value="<?php echo $row['id']; ?>"></td>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="edit_notice.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_notice.php?id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Delete this notice?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <div class="mb-3">
        <button type="submit" class="btn btn-danger">Delete Selected</button>
    </div>
</form>

<?php
$query_params = http_build_query(array(
    'search_title' => $search_title,
    'search_description' => $search_description,
    'sort_by' => $sort_by,
    'sort_dir' => $sort_dir
));
echo generate_pagination_controls($page, $total_pages, $query_params);
?>

<div class="text-center mt-2 text-muted">
  <small>Showing <?php echo ($page - 1) * get_items_per_page() + 1; ?> - <?php echo min($page * get_items_per_page(), $total_items); ?> of <?php echo $total_items; ?> notices</small>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('select_all_notices').addEventListener('change', function(e){
    const checked = e.target.checked;
    document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checked);
});

<?php if(isset($msg)){ ?>
const toast = new bootstrap.Toast(document.getElementById('successToast'));
document.getElementById('toastMessage').textContent = '<?php echo htmlspecialchars($msg); ?>';
toast.show();
<?php } ?>
</script>

</div>

</body>
</html>