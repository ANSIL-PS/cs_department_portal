<?php
$course = "BCA";
include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>BCA Programme</h1>
    <p class="lead">A career-oriented 4-year undergraduate program focused on computer applications and industry-relevant skills.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm p-4">
        <h3>BCA Overview</h3>
        <p>The BCA program blends theoretical foundations with practical software application development. Students gain skills in programming, database management, and modern computing tools.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm p-4">
        <h5>Course Duration</h5>
        <p>4 Years</p>
        <h5>Semesters</h5>
        <p>8 Semesters</p>
      </div>
    </div>
  </div>

  <div class="section-title mt-5">
    <h2>Semesters</h2>
  </div>

  <div class="row g-4">
    <?php for($i=1;$i<=8;$i++) { ?>
    <div class="col-sm-6 col-lg-3">
      <div class="card shadow-sm text-center p-4">
        <h4>Semester <?php echo $i; ?></h4>
        <p class="text-muted mb-3">Study materials and resources</p>
        <a href="bca/semester.php?id=<?php echo $i; ?>" class="btn btn-primary btn-sm">Open</a>
      </div>
    </div>
    <?php } ?>
  </div>
</section>

<?php include("../includes/footer.php"); ?>