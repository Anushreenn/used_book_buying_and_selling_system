<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];

// Handle Buy
if (isset($_GET['buy'])) {
    $book_id = intval($_GET['buy']);

    // Get seller_id of the book
    $stmt = $conn->prepare("SELECT seller_id FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->bind_result($seller_id);
    $stmt->fetch();
    $stmt->close();

    // Mark book as sold
    $conn->query("UPDATE books SET status = 'sold' WHERE book_id = $book_id");

    // Insert into transactions
    $conn->query("INSERT INTO transactions (book_id, seller_id, buyer_id) VALUES ($book_id, $seller_id, $buyer_id)");

    header("Location: dashboard.php?msg=book_bought");
    exit;
}

// Handle Add to Wishlist
if (isset($_GET['wishlist'])) {
    $book_id = intval($_GET['wishlist']);

    // Insert into wishlist
    $conn->query("INSERT INTO wishlist (buyer_id, book_id) VALUES ($buyer_id, $book_id)");

    header("Location: dashboard.php?msg=wishlist_added");
    exit;
}

// If no valid action
header("Location: dashboard.php");
exit;
?>
