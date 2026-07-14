<?php
$course = "B.Sc Computer Science";
include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>B.Sc Computer Science</h1>
    <p class="lead">A 4-year undergraduate program that develops strong computing foundations and career-ready skills.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm p-4">
        <h3>Program Overview</h3>
        <p>The B.Sc Computer Science program delivers broad knowledge in programming, algorithms, software engineering, and data systems, preparing students for technology careers and higher studies.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm p-4">
        <h5>Duration</h5>
        <p>4 Years</p>
        <h5>Structure</h5>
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
        <p class="text-muted mb-3">Materials and resources</p>
        <a href="bsc/semester.php?id=<?php echo $i; ?>" class="btn btn-primary btn-sm">Open</a>
      </div>
    </div>
    <?php } ?>
  </div>
</section>

<?php include("../includes/footer.php"); ?>