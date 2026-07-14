<?php
include("includes/header.php");
include("includes/navbar.php");
include("config/db.php");

$result = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
$galleryCount = mysqli_num_rows($result);
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>Department Gallery</h1>
    <p class="lead">Explore highlights from our labs, events, and student activities across the department.</p>
  </div>
</section>

<section class="container py-5">
  <?php if($galleryCount > 0) { ?>
  <div class="row g-4">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm overflow-hidden gallery-card h-100">
        <img src="uploads/gallery/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?>">
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
          <p class="card-text text-muted"><?php echo htmlspecialchars($row['description']); ?></p>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
  <?php } else { ?>
  <div class="card shadow-sm p-4 text-center">
    <p class="mb-0">No gallery images are available at the moment. Please check back later.</p>
  </div>
  <?php } ?>
</section>

<?php include("includes/footer.php"); ?>