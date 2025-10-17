<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order History - Book Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fce8d5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: #fff7ed;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #5d4037;
            margin-bottom: 30px;
        }

        .order {
            background-color: #ffe0b2;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-left: 5px solid #ffb300;
            border-radius: 8px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
        }

        .order strong {
            font-size: 18px;
            color: #4e342e;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background-color: #bcaaa4;
            color: black;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            background-color: #a1887f;
        }

        p {
            text-align: center;
            color: #6d4c41;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📦 My Order History</h2>

    <?php
    $result = $conn->query("
        SELECT b.title, b.author, b.price, t.transaction_date
        FROM transactions t
        JOIN books b ON t.book_id = b.book_id
        WHERE t.buyer_id = $buyer_id
        ORDER BY t.transaction_date DESC
    ");

    if ($result->num_rows == 0) {
        echo "<p>You haven’t purchased any books yet.</p>";
    } else {
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='order'>
                <strong>{$row['title']}</strong> by {$row['author']}<br>
                Price: ₹{$row['price']}<br>
                Ordered on: " . date('d M Y', strtotime($row['transaction_date'])) . "
            </div>";
        }
    }
    ?>

    <a class="back-btn" href="dashboard.php">🔙 Back to Dashboard</a>
</div>

</body>
</html>
