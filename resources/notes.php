<?php
include("../includes/header.php");
include("../includes/navbar.php");
include("../config/db.php");

$result = mysqli_query($conn, "SELECT * FROM notes ORDER BY id DESC");
$notesCount = mysqli_num_rows($result);
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>Study Materials</h1>
    <p class="lead">Browse notes and study resources for all courses and semesters.</p>
  </div>
</section>

<section class="container py-5">
  <?php if($notesCount > 0) { ?>
    <div class="row row-cols-1 row-cols-md-2 g-4">
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="col">
        <div class="resource-card h-100 p-4">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <strong><?php echo htmlspecialchars($row['course']); ?></strong>
              <p class="text-muted mb-0">Semester <?php echo htmlspecialchars($row['semester']); ?></p>
            </div>
            <span class="badge bg-primary">Notes</span>
          </div>
          <h5 class="mb-3"><?php echo htmlspecialchars($row['title']); ?></h5>
          <a href="uploads/notes/<?php echo rawurlencode($row['file_name']); ?>" class="btn btn-success btn-sm" target="_blank">Download</a>
        </div>
      </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <div class="card shadow-sm p-4 text-center">
      <p class="mb-0">No notes are available right now. Please check back later.</p>
    </div>
  <?php } ?>
</section>

<?php include("../includes/footer.php"); ?>