<?php
include("includes/header.php");
include("includes/navbar.php");
include("config/db.php");

$result = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC");
$noticeCount = mysqli_num_rows($result);
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>Latest Notices</h1>
    <p class="lead">Browse the most recent department updates, announcements, and academic alerts.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row notice-grid">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="col-lg-6">
      <div class="notice-card p-4 mb-4">
        <h5><?php echo htmlspecialchars($row['title']); ?></h5>
        <p><?php echo htmlspecialchars(strlen($row['description']) > 180 ? substr($row['description'], 0, 180) . '...' : $row['description']); ?></p>
        <small class="text-muted"><?php echo htmlspecialchars($row['created_at']); ?></small>
      </div>
    </div>
    <?php } ?>
  </div>
  <?php if($noticeCount === 0) { ?>
  <div class="row">
    <div class="col-12">
      <div class="card shadow-sm p-4 text-center">
        <p class="mb-0">There are no notices available at the moment. Please check back soon.</p>
      </div>
    </div>
  </div>
  <?php } ?>
</section>

<?php include("includes/footer.php"); ?>