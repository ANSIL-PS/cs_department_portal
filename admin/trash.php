<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit(); }
include("../config/db.php");
include("../includes/csrf.php");
include("../includes/pagination.php");

$csrf_token = get_csrf_token();
$page = get_page_number();
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'id';
$sort_dir = isset($_GET['sort_dir']) ? $_GET['sort_dir'] : 'DESC';

$allowed_sorts = array('id', 'item_type', 'title', 'deleted_at');
if(!in_array($sort_by, $allowed_sorts)) $sort_by = 'id';
if($sort_dir !== 'ASC' && $sort_dir !== 'DESC') $sort_dir = 'DESC';

$search_type = isset($_GET['search_type']) ? mysqli_real_escape_string($conn, $_GET['search_type']) : '';
$search_title = isset($_GET['search_title']) ? mysqli_real_escape_string($conn, $_GET['search_title']) : '';

$sql = "SELECT * FROM trash WHERE 1=1";
if($search_type !== '') {
    $sql .= " AND item_type='$search_type'";
}
if($search_title !== '') {
    $sql .= " AND title LIKE '%$search_title%'";
}

$total_items = get_total_count($conn, $sql);
$total_pages = get_total_pages($total_items);

$sql .= " ORDER BY $sort_by $sort_dir";
$sql = build_pagination_query($sql, $page);

$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Trash</title>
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
  <h2>Trash</h2>
  <p>Items deleted by admins. You can restore or permanently delete entries.</p>
  
  <div class="mb-3">
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
  </div>

  <form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
      <select name="search_type" class="form-control">
        <option value="">All Types</option>
        <option value="resources" <?php if($search_type=='resources') echo 'selected'; ?>>Resources</option>
        <option value="gallery" <?php if($search_type=='gallery') echo 'selected'; ?>>Gallery</option>
        <option value="faculty" <?php if($search_type=='faculty') echo 'selected'; ?>>Faculty</option>
        <option value="notices" <?php if($search_type=='notices') echo 'selected'; ?>>Notices</option>
      </select>
    </div>
    <div class="col-md-6">
      <input type="text" name="search_title" value="<?php echo htmlspecialchars($search_title); ?>" class="form-control" placeholder="Search title">
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-outline-primary">Search</button>
    </div>
  </form>

  <table class="table table-hover">
    <thead>
      <tr>
        <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'id', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'id' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">ID <?php if($sort_by === 'id') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
        <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'item_type', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'item_type' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Type <?php if($sort_by === 'item_type') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
        <th>Item ID</th>
        <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'title', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'title' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Title <?php if($sort_by === 'title') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
        <th><a href="?<?php $params = http_build_query(array_merge($_GET, array('sort_by' => 'deleted_at', 'sort_dir' => $sort_dir === 'ASC' && $sort_by === 'deleted_at' ? 'DESC' : 'ASC'))); echo $params; ?>" style="text-decoration: none; color: inherit;">Deleted At <?php if($sort_by === 'deleted_at') echo $sort_dir === 'ASC' ? '▲' : '▼'; ?></a></th>
        <th>Deleted By</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($res)) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['item_type']); ?></td>
        <td><?php echo $row['item_id']; ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo $row['deleted_at']; ?></td>
        <td><?php echo htmlspecialchars($row['deleted_by']); ?></td>
        <td>
          <a href="trash_restore.php?id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-success">Restore</a>
          <a href="trash_delete.php?id=<?php echo $row['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Permanently delete this item?');">Delete Permanently</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

  <?php
  $query_params = http_build_query(array(
      'search_type' => $search_type,
      'search_title' => $search_title,
      'sort_by' => $sort_by,
      'sort_dir' => $sort_dir
  ));
  echo generate_pagination_controls($page, $total_pages, $query_params);
  ?>

  <div class="text-center mt-2 text-muted">
    <small>Showing <?php echo ($page - 1) * get_items_per_page() + 1; ?> - <?php echo min($page * get_items_per_page(), $total_items); ?> of <?php echo $total_items; ?> items in trash</small>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if(isset($_GET['msg'])){ ?>
const toast = new bootstrap.Toast(document.getElementById('successToast'));
document.getElementById('toastMessage').textContent = '<?php echo htmlspecialchars($_GET['msg']); ?>';
toast.show();
<?php } ?>
</script>

</body>
</html>