<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$currentPath = $_SERVER['REQUEST_URI'];
$aboutPages = ['about.php', 'faculty.php', 'gallery.php'];
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">

<div class="container">

<a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
  <img src="assets/images/logo.png" alt="Department of Computer Science logo" width="64" height="64" style="object-fit: contain;">
  <span class="fw-semibold brand-text">Department of Computer Science</span>
</a>

<button class="navbar-toggler mobile-menu-toggle"
type="button"
aria-label="Toggle navigation"
data-bs-toggle="collapse"
data-bs-target="#navbarNav"
aria-controls="navbarNav"
aria-expanded="false">
  <span class="menu-icon"></span>
  <span class="menu-icon"></span>
  <span class="menu-icon"></span>
</button>

<div class="collapse navbar-collapse"
id="navbarNav">

<ul class="navbar-nav ms-auto align-items-center">

<li class="nav-item me-2 home-btn-item">
  <a class="nav-link d-flex align-items-center <?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>" href="index.php">
    <i class="bi bi-house-fill me-2"></i> Home
  </a>
</li>

<li class="nav-item dropdown">

<a class="nav-link dropdown-toggle <?php echo in_array($currentPage, $aboutPages) ? 'active' : ''; ?>"
href="#"
data-bs-toggle="dropdown">
About Us

</a>

<ul class="dropdown-menu">

<li>
<a class="dropdown-item"
href="about.php">Department Profile</a>
</li>

<li>
<a class="dropdown-item"
href="faculty.php">Faculty</a>
</li>

<li>
<a class="dropdown-item"
href="gallery.php">Department Gallery</a>
</li>

</ul>

</li>

<li class="nav-item dropdown">

<a class="nav-link dropdown-toggle <?php echo strpos($currentPath, '/bca/') !== false || strpos($currentPath, '/bsc/') !== false ? 'active' : ''; ?>"
href="#"
role="button"
data-bs-toggle="dropdown">Courses</a>

<ul class="dropdown-menu">

<li>
<a class="dropdown-item"
href="bca/index.php">BCA</a>
</li>

<li>
<a class="dropdown-item"
href="bsc/index.php">B.Sc Computer Science</a>
</li>



</ul>

</li>

<li class="nav-item">
<a class="nav-link <?php echo $currentPage === 'calendar.php' ? 'active' : ''; ?>"
href="calendar.php">Academic Calendar</a>
</li>

<li class="nav-item">
<a class="nav-link <?php echo $currentPage === 'fyugp.php' ? 'active' : ''; ?>"
href="fyugp.php">FYUGP</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="https://drive.google.com/drive/folders/1FVYelmBgVOe6FKOAF-iWnHmtv4ayPj-B?usp=drive_link"
target="_blank"
title="Access Syllabus on Google Drive">
<i class="bi bi-book me-2"></i>Syllabus
</a>
</li>

<li class="nav-item">
<a class="nav-link <?php echo $currentPage === 'notices.php' ? 'active' : ''; ?>"
href="notices.php">Notices</a>
</li>

<li class="nav-item">
<a class="nav-link <?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>"
href="contact.php">Contact Us</a>
</li>

<li class="nav-item ms-2">
  <a class="nav-link <?php echo $currentPage === 'search.php' ? 'active' : ''; ?>"
     href="search.php"
     title="Search">
    <i class="bi bi-search fs-5"></i>
    <span class="nav-mobile-text">Search</span>
  </a>
</li>

</ul>

</div>

</div>

</nav>