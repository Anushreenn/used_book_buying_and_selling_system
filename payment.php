<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['book_id'])) {
    echo "Invalid request.";
    exit;
}

$book_id = intval($_GET['book_id']);
$buyer_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM books WHERE book_id = $book_id AND status = 'available'");
if ($result->num_rows == 0) {
    echo "Book not found or already sold.";
    exit;
}
$book = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $method = $_POST['payment_method'];
    $seller_id = $book['seller_id'];

    $stmt = $conn->prepare("INSERT INTO transactions (book_id, buyer_id, seller_id, transaction_date, payment_method) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("iiis", $book_id, $buyer_id, $seller_id, $method);
    $stmt->execute();

    $conn->query("UPDATE books SET status = 'sold' WHERE book_id = $book_id");

    echo "<script>alert('Payment successful via $method!'); window.location='order_history.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <style>
        body {
            background-color: #f7e4c2;
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
        }
        .payment-box {
            background: #fff3e0;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            text-align: center;
            color: #6d4c41;
        }
        label {
            font-weight: bold;
        }
        select, button {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        button {
            background-color: #6d4c41;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #4e342e;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #5d4037;
        }
    </style>
</head>
<body>
<div class="payment-box">
    <h2>Pay for: <?= $book['title'] ?></h2>
    <p><strong>Author:</strong> <?= $book['author'] ?></p>
    <p><strong>Price:</strong> ₹<?= $book['price'] ?></p>

    <form method="post">
        <label>Select Payment Method:</label>
        <select name="payment_method" required>
            <option value="">-- Choose Method --</option>
            <option value="UPI">UPI</option>
            <option value="Net Banking">Net Banking</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Cash on Delivery">Cash on Delivery</option>
        </select>
        <button type="submit">Confirm Payment</button>
    </form>
    <a href="dashboard.php" class="back-link">🔙 Back to Dashboard</a>
</div>
</body>
</html>
