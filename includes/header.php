<?php

if (!isset($basePath)) {
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT']);
    $siteRoot = realpath(__DIR__ . '/..');
    $basePath = '';

    if ($docRoot !== false && $siteRoot !== false) {
        $docRoot = str_replace('\\', '/', $docRoot);
        $siteRoot = str_replace('\\', '/', $siteRoot);
        if (strpos($siteRoot, $docRoot) === 0) {
            $basePath = substr($siteRoot, strlen($docRoot));
        }
    }

    if ($basePath === false || $basePath === '/') {
        $basePath = '';
    }
}
$baseHref = $basePath ? $basePath . '/' : '/';
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Department of Computer Science</title>
<meta name="description" content="Department of Computer Science - academic programs, faculty, resources, notices, and student support for BCA and B.Sc students.">

<base href="<?php echo $baseHref; ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css?v=20260713">

</head>

<body id="top">