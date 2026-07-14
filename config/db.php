<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "cs_department"
);

if (!$conn) {
    die("Connection failed. Please try again later.");
}

mysqli_set_charset($conn, 'utf8mb4');

?>