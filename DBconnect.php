<?php
// Open the connection used by all pages.
$conn = mysqli_connect('localhost', 'root', '', 'university_sports');

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>
