<?php
include("../includes/header.php");
include("../includes/navbar.php");

$semester = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$isDriveSemester = in_array($semester, [1, 2, 3, 4, 5, 6, 7, 8], true);
$notesLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1ZD2loES_AEBIsIUrWwIO9R_0JRZ_8Edv?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/1RYttWpsdekEcVIgEKtSu1GNIhmxVq1aS?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/15O2XBaVJ6Ym-AIlCNdzA8Z-9WWfMbWvw?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/1Cd3S1t1Z5_4YId3UEy6fVbWG8BWOf20a?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/1A1uia-WKtelNImyXiBR_EPONx3NvfJnv?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/19Ac0yKq4WMbCIQGYN2MjgnrXXZvxSAVO?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/1pre7pDbaw85lNaN2Z5aTkaBB806XHy1i?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/117TBRCKY-ogsHceBmJ6gQQdAZ8u-M00W?usp=drive_link' : "resources/view.php?type=NOTE&course=B.Sc%20Computer%20Science&semester={$semester}")))))));
$labManualsLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1W2k3qWum6GLaHKDR43lmC5PLzSyj5pjJ?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/10Zqo5x2s0dOuFgR15SeXna64zNeEz8yL?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/1voQ6Hjr92ovDGuT86kByUAdNO-cfvIEA?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/1n0pu4cRD9FJ2enj3W3QOGm_1VjlwsoR3?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/11Ivn7x8iDGnWsrKW7YGT_t5c_CHE0SPK?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/10dviFXvt5DsjS_kPmRGv1Ipl0oF_oAuN?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/19zm8SajYbcWu9hMrxHM7FWI5KOIeNdnh?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1EH_vQRXFOkUu3ACp2cXGcFArf9BIH5J9?usp=drive_link' : "resources/view.php?type=LAB_MANUAL&course=B.Sc%20Computer%20Science&semester={$semester}")))))));
$labProgramsLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1Z9sGlSELXdHX6CVT00W7UCa6JoG3kk8k?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/1_I21czoUk7FVo_cK2kswWIzEaYK_7rAz?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/1JtkCx7rJcsJ5FCvutGB4-JQ-S6s6rlsm?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/1hCmFYYj8N7ohL06387FWkOXCYwRTM68H?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/11OYSYLl4dB70wALHJhwrYFqtp2Rytr_f?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/1Z9SOl9igMTVfvy8rvH2y7umICMPBpPyz?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/1gE1G9kLbyIkFM4eQ4MZz4lQTTmLsgDYm?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1R8cMnpQw31QrT4xTnXB553YDqedBUqiT?usp=drive_link' : "resources/view.php?type=LAB_PROGRAM&course=B.Sc%20Computer%20Science&semester={$semester}")))))));
$questionPapersLink = $semester === 1 ? 'https://drive.google.com/drive/folders/1sAV4TJAb410yXO_FJxFmi7NaLQsC_MuA?usp=drive_link' : ($semester === 2 ? 'https://drive.google.com/drive/folders/13x-JKW9IxTIN-lOBQDWDC2_Nfv2Wq3Kq?usp=drive_link' : ($semester === 3 ? 'https://drive.google.com/drive/folders/1DsCxZ3lQO7AZd8iWeEoOAxcQhZQtHIT3?usp=drive_link' : ($semester === 4 ? 'https://drive.google.com/drive/folders/13DxIVKo0K2XtAqzMbu2uVldjSYZYlu5U?usp=drive_link' : ($semester === 5 ? 'https://drive.google.com/drive/folders/1ErbpGaNjZRK35T7Ofdw1-DPcXHTT4oYP?usp=drive_link' : ($semester === 6 ? 'https://drive.google.com/drive/folders/117s73oAeSqmPzLSn-5_13RwH3uErhemM?usp=drive_link' : ($semester === 7 ? 'https://drive.google.com/drive/folders/19hwBoyFXPWrHToXwpbDGam9aoiitIbKq?usp=drive_link' : ($semester === 8 ? 'https://drive.google.com/drive/folders/1pf8zIFGldOmSSyIJX0yAWMbRtRxT7D2G?usp=drive_link' : "resources/view.php?type=QUESTION_PAPER&course=B.Sc%20Computer%20Science&semester={$semester}")))))));
$externalTarget = $isDriveSemester ? ' target="_blank" rel="noopener noreferrer"' : '';
$notesButtonText = $isDriveSemester ? 'Open Notes on Google Drive' : 'View Notes';
$labManualsButtonText = $isDriveSemester ? 'Open Lab Manuals on Google Drive' : 'View Lab Manuals';
$labProgramsButtonText = $isDriveSemester ? 'Open Lab Programs on Google Drive' : 'View Lab Programs';
$questionPapersButtonText = $isDriveSemester ? 'Open Question Papers on Google Drive' : 'View Question Papers';
?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>B.Sc Semester <?php echo $semester; ?></h1>
    <p class="lead">Access semester resources for B.Sc Computer Science including notes, lab manuals, programs, and question papers.</p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-sm p-4 h-100">
        <h3>Semester <?php echo $semester; ?> Resources</h3>
        <p class="text-muted">Find and download materials for your current semester. Use the resource links to filter by type, course, and semester.</p>
        <ul class="list-unstyled calendar-list mt-4">
          <li><strong>Program:</strong> B.Sc Computer Science</li>
          <li><strong>Semester:</strong> <?php echo $semester; ?></li>
          <li><strong>Resources:</strong> Notes, Lab Manuals, Lab Programs, Question Papers</li>
        </ul>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="row g-4">
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>📚 Notes</h4>
            <p class="text-muted">Semester <?php echo $semester; ?> notes for your courses.</p>
            <a href="<?php echo $notesLink; ?>" class="btn btn-primary"<?php echo $externalTarget; ?>><?php echo $notesButtonText; ?></a>
          </div>
        </div>
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>🧪 Lab Manuals</h4>
            <p class="text-muted">Lab manuals and guides for semester <?php echo $semester; ?>.</p>
            <a href="<?php echo $labManualsLink; ?>" class="btn btn-success"<?php echo $externalTarget; ?>><?php echo $labManualsButtonText; ?></a>
          </div>
        </div>
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>💻 Lab Programs</h4>
            <p class="text-muted">Programming assignments and lab programs for semester <?php echo $semester; ?>.</p>
            <a href="<?php echo $labProgramsLink; ?>" class="btn btn-warning"<?php echo $externalTarget; ?>><?php echo $labProgramsButtonText; ?></a>
          </div>
        </div>
        <div class="col-12">
          <div class="card shadow-sm p-4 text-center h-100">
            <h4>📄 Question Papers</h4>
            <p class="text-muted">Previous semester question papers for practice.</p>
            <a href="<?php echo $questionPapersLink; ?>" class="btn btn-danger"<?php echo $externalTarget; ?>><?php echo $questionPapersButtonText; ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-4 text-center">
    <a href="bsc/index.php" class="btn btn-secondary">← Back to Semesters</a>
  </div>
</section>

<?php include("../includes/footer.php"); ?>