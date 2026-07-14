<?php
include("config/db.php");

$keyword = "";
$results = [];
$searchPerformed = false;
$isAjax = isset($_GET['ajax']);

if (isset($_GET['search'])) {
    $searchPerformed = true;
    $keyword = trim($_GET['search']);

    if ($keyword !== '') {
        $normalized = strtolower(preg_replace('/[^a-z0-9]+/', ' ', $keyword));

        $redirectMap = [
            '/\bbca\b/' => 'bca/index.php',
            '/\bbsc\b|\bb sc\b/' => 'bsc/index.php',
            '/\bfyugp\b/' => 'fyugp.php',
            '/\bcalendar\b|academic calendar/' => 'calendar.php',
            '/\bnotice(s)?\b/' => 'notices.php',
            '/\bcontact\b|contact us/' => 'contact.php',
            '/\babout\b|about us/' => 'about.php',
            '/\bfaculty\b|teacher(s)?/' => 'faculty.php',
            '/\bgallery\b/' => 'gallery.php',
            '/\bhome\b|index/' => 'index.php'
        ];

        foreach ($redirectMap as $pattern => $target) {
            if (preg_match($pattern, $normalized)) {
                if (!$isAjax) {
                    header('Location: ' . $target);
                    exit;
                }
                break;
            }
        }

        $escapedKeyword = mysqli_real_escape_string($conn, $keyword);
        $like = "%$escapedKeyword%";

        $resourceQuery = "SELECT title, description, course, semester, resource_type, upload_date AS created_at, file_name
            FROM resources
            WHERE title LIKE '$like'
               OR description LIKE '$like'
               OR course LIKE '$like'
               OR semester LIKE '$like'
               OR resource_type LIKE '$like'
            ORDER BY upload_date DESC";
        $resourceResult = mysqli_query($conn, $resourceQuery);
        while ($row = mysqli_fetch_assoc($resourceResult)) {
            $results[] = [
                'type' => 'Resource',
                'badge' => $row['resource_type'],
                'title' => $row['title'],
                'description' => $row['description'],
                'meta' => ($row['course'] ? $row['course'] : 'General') . ' • Semester ' . ($row['semester'] ? $row['semester'] : 'N/A'),
                'date' => $row['created_at'],
                'link' => 'uploads/resources/' . rawurlencode($row['file_name']),
                'button_label' => 'Download'
            ];
        }

        $noticeQuery = "SELECT title, description, created_at
            FROM notices
            WHERE title LIKE '$like'
               OR description LIKE '$like'
            ORDER BY created_at DESC";
        $noticeResult = mysqli_query($conn, $noticeQuery);
        while ($row = mysqli_fetch_assoc($noticeResult)) {
            $results[] = [
                'type' => 'Notice',
                'badge' => 'Notice',
                'title' => $row['title'],
                'description' => $row['description'],
                'meta' => 'Posted on ' . $row['created_at'],
                'date' => $row['created_at'],
                'link' => 'notices.php',
                'button_label' => 'View Notice'
            ];
        }
    }
}
?>

<?php include("includes/header.php"); ?>
<?php include("includes/navbar.php"); ?>

<section class="page-banner py-5">
  <div class="container text-white">
    <h1>Search Resources</h1>
    <p class="lead">Find notes, lab manuals, question papers, notices, and more in one place.</p>
  </div>
</section>

<section class="container py-5">
  <form method="GET" class="mb-4" id="searchForm">
    <div class="position-relative">
      <div class="input-group shadow-sm rounded-pill overflow-hidden border border-1 border-light">
        <input type="text" name="search" id="liveSearchInput" class="form-control form-control-lg border-0" placeholder="Search by title, course, semester, or topic" value="<?php echo htmlspecialchars($keyword); ?>">
        <button class="btn btn-primary btn-lg px-4" type="submit">Search</button>
      </div>
      <div id="liveSearchResults" class="list-group position-absolute w-100 mt-2 shadow-sm d-none" style="z-index:1000;"></div>
    </div>
  </form>

  <?php if ($searchPerformed) { ?>
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
      <p class="mb-2 mb-md-0 text-muted">
        <?php echo count($results); ?> result<?php echo count($results) === 1 ? '' : 's'; ?> found
        <?php if ($keyword !== '') { ?>for "<?php echo htmlspecialchars($keyword); ?>"<?php } ?>
      </p>
      <?php if ($keyword === '') { ?>
      <small class="text-muted">Enter a keyword to begin searching.</small>
      <?php } ?>
    </div>

    <?php if ($keyword !== '' && count($results) > 0) { ?>
      <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php foreach ($results as $row) { ?>
        <div class="col">
          <div class="resource-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <span class="badge bg-primary text-uppercase small"><?php echo htmlspecialchars($row['badge']); ?></span>
              </div>
              <small class="text-muted"><?php echo htmlspecialchars($row['date']); ?></small>
            </div>
            <h5 class="mb-2"><?php echo htmlspecialchars($row['title']); ?></h5>
            <p class="text-muted mb-4"><?php echo htmlspecialchars($row['description'] ?: 'No description available.'); ?></p>
            <p class="small text-muted mb-3"><?php echo htmlspecialchars($row['meta']); ?></p>
            <a href="<?php echo htmlspecialchars($row['link']); ?>" class="btn btn-success btn-sm" target="_blank"><?php echo htmlspecialchars($row['button_label']); ?></a>
          </div>
        </div>
        <?php } ?>
      </div>
    <?php } elseif ($keyword !== '') { ?>
      <div class="alert alert-warning mt-4">No results found for "<?php echo htmlspecialchars($keyword); ?>" in the selected category.</div>
    <?php } ?>
  <?php } ?>
</section>

<?php include("includes/footer.php"); ?>

<script>
const input = document.getElementById('liveSearchInput');
const resultsBox = document.getElementById('liveSearchResults');
const form = document.getElementById('searchForm');

if (input && resultsBox) {
  input.addEventListener('input', function () {
    const query = this.value.trim();

    if (query.length < 2) {
      resultsBox.classList.add('d-none');
      resultsBox.innerHTML = '';
      return;
    }

    const params = new URLSearchParams();
    params.set('search', query);
    params.set('ajax', '1');

    fetch('search.php?' + params.toString())
      .then(response => response.text())
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const items = Array.from(doc.querySelectorAll('.resource-card')).slice(0, 5);

        if (!items.length) {
          resultsBox.innerHTML = '<div class="list-group-item text-muted">No suggestions found</div>';
          resultsBox.classList.remove('d-none');
          return;
        }

        resultsBox.innerHTML = items.map(card => {
          const title = card.querySelector('h5')?.textContent || 'Result';
          const link = card.querySelector('a')?.getAttribute('href') || '#';
          return `<a href="${link}" class="list-group-item list-group-item-action" target="_blank">${title}</a>`;
        }).join('');

        resultsBox.classList.remove('d-none');
      })
      .catch(() => {
        resultsBox.innerHTML = '<div class="list-group-item text-muted">Unable to load suggestions</div>';
        resultsBox.classList.remove('d-none');
      });
  });

  document.addEventListener('click', function (event) {
    if (!resultsBox.contains(event.target) && event.target !== input) {
      resultsBox.classList.add('d-none');
    }
  });

  form.addEventListener('submit', function () {
    resultsBox.classList.add('d-none');
  });
}
</script>