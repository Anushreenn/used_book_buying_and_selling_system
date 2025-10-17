<?php
$conn = new mysqli("localhost", "root", "", "used_book_market");
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
?>
