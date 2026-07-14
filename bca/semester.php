<?php
include("../includes/header.php");
include("../includes/navbar.php");

$semester = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$isDriveSemester = in_array($semester, [1, 2, 3, 4, 5, 6, 7, 8], true);
$notesLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1VvfO2XyIA8DT_L1O2bSHTqOcqRWUelS2?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/1eWPyv2kTKnknhTcntkT1Jq139ITcu-J-?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/15B8wx4y7CrGvwS08AnbYhtD34eswT4vN?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/13KF02_Q9NQimnSUQdOg1ytQw8iBrG3jW?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/1ECvEs-BDmhqF58LSAa96mABhKAwpTsrJ?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/1myGvwOs3m-htzHhPxi2gDG28emILrLJ0?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/18f_SuhXeBhpx_hTOw1d0BhTcOdJ6WWHa?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1Dj_IxKLe5ZoUXrTt97Uk87QHrxrMN-Ae?usp=drive_link' : "resources/view.php?type=NOTE&course=BCA&semester={$semester}")))))));
$labManualsLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1hwMYz3WzvXt08zUxIIHORHXV2w5vXbz9?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/14ciXpQoZf2yE8p8yjbkvVFfgseKE3Arv?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/1KNen0QMuYno8_i0J8BJ_2UNfeZeRgsHb?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/1dJZuv73z8o0atecnEDN-AknhOfnY-9pQ?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/16yAeFh-lWfeviCy7G4iE0GM21sJ_-xKV?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/1kxAetmjIry0UQGoaRXR5qF9-X2WldQ_3?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/1CtLs5h6qhfpcEFt1pkBcvM6qyMOfH-VD?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1utfCkSLsRWsRlf-z4sMHcA14UM_MSz5i?usp=drive_link' : "resources/view.php?type=LAB_MANUAL&course=BCA&semester={$semester}")))))));
$labProgramsLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1lmbtaAPwWVly4tRagW4lh-62P3x6A2Q6?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/1BS_XMuXHILHvJ3HDmjTx5LAvP9duZfIb?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/1_cxrvqZp1zYjz7wUSWp2Q6CCR51Jj6zq?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/1nORcDi4I-cEg-BVEEJyTJJ7FAtBWiT3R?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/1QZOzaveWJ7AlQtnj-hwVCXTBOkH35QjA?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/1WNybS4wFG4cEgNZIezL46qnEqL4mkEWc?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/1zZH0f6RA89LtxMHy1FbDk3gnAYhX-AEb?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1qA3WTtyKQZQ5Lz-h9_c8iKOf1wW4BKwo?usp=drive_link' : "resources/view.php?type=LAB_PROGRAM&course=BCA&semester={$semester}")))))));
$questionPapersLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1tVp_BN-GYPpHVhHWXCLrVc3WxdASnGoO?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/1mLBndU5yHI_L1NTvzfbomSOLknO345JT?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/1viP9m1E_j5yPz_846nbHjH_JPLVftzyW?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/1L6NlXnONuossyO6tTRKt4RtofwZ4qo1Q?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/1HLedVGe2SvHeGZUCRLNJ2BL1K9TDtUgg?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/1cHQi8oGQTfPuM75xTQ77vbrMCjvy8by7?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/1kjPoMOXBFyWZsqbDtt4LOLYdErnz4aol?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1WowHMx3xU44q8_iHIzVadDZgB70BRiSn?usp=drive_link' : "resources/view.php?type=QUESTION_PAPER&course=BCA&semester={$semester}")))))));
$externalTarget = $isDriveSemester ? ' target="_blank" rel="noopener noreferrer"' : '';
$notesButtonText = $isDriveSemester ? 'Open Notes on Google Drive' : 'View Notes';
$labManualsButtonText = $isDriveSemester ? 'Open Lab Manuals on Google Drive' : 'View Lab Manuals';
$labProgramsButtonText = $isDriveSemester ? 'Open Lab Programs on Google Drive' : 'View Lab Programs';
$questionPapersButtonText = $isDriveSemester ? 'Open Question Papers on Google Drive' : 'View Question Papers';
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>BCA Semester <?php echo $semester; ?></h1>
    <p class="lead">Access semester resources for the BCA program, including notes, lab manuals, programs, and question papers.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-sm p-4 h-100">
        <h3>Semester <?php echo $semester; ?> Resources</h3>
        <p class="text-muted">Browse all available course materials for this semester. Download the files directly and prepare for classes, labs, and exams.</p>
        <ul class="list-unstyled calendar-list mt-4">
          <li><strong>Course:</strong> BCA</li>
          <li><strong>Semester:</strong> <?php echo $semester; ?></li>
          <li><strong>Available types:</strong> Notes, Lab Manuals, Lab Programs, Question Papers</li>
        </ul>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="row g-4">
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>📚 Notes</h4>
            <p class="text-muted">Course notes and lecture materials for semester <?php echo $semester; ?>.</p>
            <?php if ($isDriveSemester): ?>
            <a href="<?php echo $notesLink; ?>" class="btn btn-primary"<?php echo $externalTarget; ?>><?php echo $notesButtonText; ?></a>
            <?php else: ?>
            <a href="https://drive.google.com/drive/folders/1FVYelmBgVOe6FKOAF-iWnHmtv4ayPj-B?usp=drive_link" class="btn btn-primary" target="_blank">View Notes</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>🧪 Lab Manuals</h4>
            <p class="text-muted">Practical lab manuals and instructions for semester <?php echo $semester; ?>.</p>
            <a href="<?php echo $labManualsLink; ?>" class="btn btn-success"<?php echo $externalTarget; ?>><?php echo $labManualsButtonText; ?></a>
          </div>
        </div>
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>💻 Lab Programs</h4>
            <p class="text-muted">Programming exercises and lab resources for semester <?php echo $semester; ?>.</p>
            <a href="<?php echo $labProgramsLink; ?>" class="btn btn-warning"<?php echo $externalTarget; ?>><?php echo $labProgramsButtonText; ?></a>
          </div>
        </div>
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>📄 Question Papers</h4>
            <p class="text-muted">Previous question papers and exam preparation resources.</p>
            <a href="<?php echo $questionPapersLink; ?>" class="btn btn-danger"<?php echo $externalTarget; ?>><?php echo $questionPapersButtonText; ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-4 text-center">
    <a href="bca/index.php" class="btn btn-secondary">← Back to Semesters</a>
  </div>
</section>

<?php include("../includes/footer.php"); ?>