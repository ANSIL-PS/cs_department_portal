<?php
include("includes/header.php");
include("includes/navbar.php");
include("config/db.php");

$result = mysqli_query($conn, "SELECT * FROM faculty ORDER BY id DESC");
$facultyCount = mysqli_num_rows($result);
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>Faculty Members</h1>
    <p class="lead">Meet the experienced faculty who guide our students in research, learning, and career development.</p>
  </div>
</section>

<section class="container py-5">
  <?php if($facultyCount > 0) { ?>
  <div class="row g-4">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm overflow-hidden faculty-card h-100">
        <img src="uploads/faculty/<?php echo htmlspecialchars($row['photo']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
          <p class="text-primary mb-1"><?php echo htmlspecialchars($row['designation']); ?></p>
          <p class="text-muted mb-1"><?php echo htmlspecialchars($row['qualification']); ?></p>
          <p class="text-muted mb-2"><?php echo htmlspecialchars($row['specialization']); ?></p>
          <p class="mb-0"><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></p>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
  <?php } else { ?>
  <div class="card shadow-sm p-4 text-center">
    <p class="mb-0">Faculty information is not available right now. Please check again later.</p>
  </div>
  <?php } ?>
</section>

<?php include("includes/footer.php"); ?>