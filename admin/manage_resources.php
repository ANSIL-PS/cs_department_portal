<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../config/db.php");
include("../includes/csrf.php");
include("../includes/pagination.php");

// Generate CSRF token
$csrf_token = get_csrf_token();

// Get pagination and sort parameters
$page = get_page_number();
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'id';
$sort_dir = isset($_GET['sort_dir']) ? $_GET['sort_dir'] : 'DESC';

// Validate sort parameters for SQL injection prevention
$allowed_sorts = array('id', 'title', 'resource_type', 'course', 'semester');
if(!in_array($sort_by, $allowed_sorts)) $sort_by = 'id';
if($sort_dir !== 'ASC' && $sort_dir !== 'DESC') $sort_dir = 'DESC';

// Build WHERE clause
$search_title = isset($_GET['search_title']) ? mysqli_real_escape_string($conn, $_GET['search_title']) : '';
$search_type = isset($_GET['search_type']) ? mysqli_real_escape_string($conn, $_GET['search_type']) : '';
$search_course = isset($_GET['search_course']) ? mysqli_real_escape_string($conn, $_GET['search_course']) : '';
$search_semester = isset($_GET['search_semester']) ? mysqli_real_escape_string($conn, $_GET['search_semester']) : '';

$sql = "SELECT * FROM resources WHERE 1=1";
if($search_title !== '') {
    $sql .= " AND title LIKE '%$search_title%'";
}
if($search_type !== '') {
    $sql .= " AND resource_type='$search_type'";
}
if($search_course !== '') {
    $sql .= " AND course='$search_course'";
}
if($search_semester !== '') {
    $sql .= " AND semester='$search_semester'";
}

// Get total count for pagination
$total_items = get_total_count($conn, $sql);
$total_pages = get_total_pages($total_items);

// Add ORDER BY and LIMIT
$sql .= " ORDER BY $sort_by $sort_dir";
$sql = build_pagination_query($sql, $page);

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manage Resources</title>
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

<h2>Manage Resources</h2>

<?php if(isset($_GET['msg'])){ echo "<div class='alert alert-success'>".htmlspecialchars($_GET['msg'])."</div>"; } ?>

<div class="mb-3">
    <a href="upload_resource.php" class="btn btn-primary">Upload New Resource</a>
    <a href="export_resources.php<?php echo '?search_title=' . urlencode($search_title) . '&search_type=' . urlencode($search_type) . '&search_course=' . urlencode($search_course) . '&search_semester=' . urlencode($search_semester); ?>" class="btn btn-info ms-2">Export to CSV</a>
    <a href="dashboard.php" class="btn btn-secondary ms-2">Back to Dashboard</a>
</div>

<form method="GET" class="row g-2 mb-4">
  <div class="col-md-3">
    <input type="text" name="search_title" value="<?php echo htmlspecialchars($search_title); ?>" class="form-control" placeholder="Search title">
  </div>
  <div class="col-md-3">
    <select name="search_type" class="form-control">
      <option value="">All Types</option>
      <option value="NOTE" <?php if($search_type=='NOTE') echo 'selected'; ?>>NOTE</option>
      <option value="LAB_MANUAL" <?php if($search_type=='LAB_MANUAL') echo 'selected'; ?>>LAB_MANUAL</option>
      <option value="LAB_PROGRAM" <?php if($search_type=='LAB_PROGRAM') echo 'selected'; ?>>LAB_PROGRAM</option>
      <option value="QUESTION_PAPER" <?php if($search_type=='QUESTION_PAPER') echo 'selected'; ?>>QUESTION_PAPER</option>
      <option value="FYUGP_DOCUMENT" <?php if($search_type=='FYUGP_DOCUMENT') echo 'selected'; ?>>FYUGP_DOCUMENT</option>
      <option value="SYLLABUS" <?php if($search_type=='SYLLABUS') echo 'selected'; ?>>SYLLABUS</option>
    </select>
  </div>
  <div class="col-md-3">
    <select name="search_course" class="form-control">
      <option value="">All Courses</option>
      <option value="BCA" <?php if($search_course=='BCA') echo 'selected'; ?>>BCA</option>
      <option value="B.Sc CS" <?php if($search_course=='B.Sc CS') echo 'selected'; ?>>B.Sc CS</option>
      <option value="FYUGP" <?php if($search_course=='FYUGP') echo 'selected'; ?>>FYUGP</option>
    </select>
  </div>
  <div class="col-md-2">
    <select name="search_semester" class="form-control">
      <option value="">All Semesters</option>
      <?php for($i=1;$i<=8;$i++){ ?>
      <option value="<?php echo $i; ?>" <?php if($search_semester==$i) echo 'selected'; ?>><?php echo $i; ?></option>
      <?php } ?>
    </select>
  </div>
  <div class="col-md-1 d-grid">
    <button type="submit" class="btn btn-outline-primary">Search</button>
  </div>
</form>

<form method="POST" action="bulk_delete.php" onsubmit="return confirm('Delete selected resources?');">
  <input type="hidden" name="type" value="resources">
  <?php csrf_token_field(); ?>
  <div class="card shadow-sm">
    <div class="card-body p-0 overflow-auto">
      <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th><input type="checkbox" id="select_all_resources"></th>
          <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'id', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'id' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">ID <?php if($sort_by === 'id') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
          <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'title', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'title' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Title <?php if($sort_by === 'title') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
          <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'resource_type', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'resource_type' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Type <?php if($sort_by === 'resource_type') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
          <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'course', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'course' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Course <?php if($sort_by === 'course') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
          <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'semester', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'semester' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Semester <?php if($sort_by === 'semester') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
          <th>File</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><input type="checkbox" name="ids[]" value="<?php echo $row['id']; ?>"></td>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo htmlspecialchars($row['resource_type']); ?></td>
          <td><?php echo htmlspecialchars($row['course']); ?></td>
          <td><?php echo htmlspecialchars($row['semester']); ?></td>
          <td><?php echo htmlspecialchars($row['file_name']); ?></td>
          <td>
            <a href="edit_resource.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="delete_resource.php?id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Delete this resource?');">Delete</a>
            <a href="../uploads/resources/<?php echo $row['file_name']; ?>" target="_blank" class="btn btn-sm btn-success ms-2">Open</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  </div>

  <div class="mt-3">
    <button type="submit" class="btn btn-danger">Delete Selected</button>
  </div>
</form>

<?php
$query_params = http_build_query(array(
    'search_title' => $search_title,
    'search_type' => $search_type,
    'search_course' => $search_course,
    'search_semester' => $search_semester,
    'sort_by' => $sort_by,
    'sort_dir' => $sort_dir
));
echo generate_pagination_controls($page, $total_pages, $query_params);
?>

<div class="text-center mt-2 text-muted">
  <small>Showing <?php echo ($page - 1) * get_items_per_page() + 1; ?> - <?php echo min($page * get_items_per_page(), $total_items); ?> of <?php echo $total_items; ?> resources</small>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('select_all_resources').addEventListener('change', function(e){
  const checked = e.target.checked;
  document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checked);
});

// Show toast if success message in URL
<?php if(isset($_GET['msg'])){ ?>
const toast = new bootstrap.Toast(document.getElementById('successToast'));
document.getElementById('toastMessage').textContent = '<?php echo htmlspecialchars($_GET['msg']); ?>';
toast.show();
<?php } ?>
</script>

</div>

</body>
</html>
