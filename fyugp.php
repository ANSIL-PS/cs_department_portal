<?php include("includes/header.php"); ?>
<?php include("includes/navbar.php"); ?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>FYUGP Programme</h1>
    <p class="lead">Four Year Undergraduate Programme with a strong focus on academic excellence, research and practical learning.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm p-4 h-100">
        <h4>Programme Duration</h4>
        <p>4 Years</p>
        <p>8 Semesters</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm p-4 h-100">
        <h4>Credit System</h4>
        <p>Credit based curriculum with Major, Minor, MDC, SEC and VAC courses.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm p-4 h-100">
        <h4>Research Focus</h4>
        <p>Internships, projects and research work prepare students for future innovation.</p>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="section-title">
    <h2>Semester Structure</h2>
  </div>
  <div class="row g-4">
    <?php for($i=1;$i<=8;$i++) { ?>
      <div class="col-sm-6 col-md-3">
        <div class="card shadow-sm text-center p-4">
          <h5 class="mb-0">Semester <?php echo $i; ?></h5>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow-sm p-4">
        <h4>Course Components</h4>
        <ul>
          <li>Major Courses</li>
          <li>Minor Courses</li>
          <li>MDC Courses</li>
          <li>SEC Courses</li>
          <li>VAC Courses</li>
          <li>Internship</li>
          <li>Research Project</li>
        </ul>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm p-4">
        <h4>Exit Options</h4>
        <ul>
          <li>After 1 Year → Certificate</li>
          <li>After 2 Years → Diploma</li>
          <li>After 3 Years → Degree</li>
          <li>After 4 Years → Honours / Honours with Research</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php include("includes/footer.php"); ?>