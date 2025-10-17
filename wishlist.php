<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];

// Handle removal
if (isset($_POST['remove_id'])) {
    $remove_id = intval($_POST['remove_id']);
    $conn->query("DELETE FROM wishlist WHERE buyer_id = $buyer_id AND book_id = $remove_id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f3e5ab;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: #fff8e1;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #5d4037;
            margin-bottom: 30px;
        }

        .book {
            background-color: #ffe0b2;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-left: 5px solid #ffb300;
            border-radius: 8px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
            position: relative;
        }

        .book strong {
            font-size: 18px;
            color: #4e342e;
        }

        .remove-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #d84315;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .remove-btn:hover {
            background-color: #bf360c;
        }

        .buy-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background-color: #6d4c41;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
        }

        .buy-btn:hover {
            background-color: #4e342e;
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
    <h2>❤️ My Wishlist</h2>

    <?php
    $result = $conn->query("
        SELECT b.book_id, b.title, b.author, b.price, b.book_condition
        FROM wishlist w
        JOIN books b ON w.book_id = b.book_id
        WHERE w.buyer_id = $buyer_id
    ");

    if ($result->num_rows == 0) {
        echo "<p>Your wishlist is currently empty.</p>";
    } else {
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='book'>
                <form method='POST'>
                    <input type='hidden' name='remove_id' value='{$row['book_id']}'>
                    <button type='submit' class='remove-btn'>Remove</button>
                </form>
                <strong>{$row['title']}</strong><br>
                Author: {$row['author']}<br>
                Condition: {$row['book_condition']}<br>
                Price: ₹{$row['price']}<br><br>
                <a href='payment.php?book_id={$row['book_id']}' class='buy-btn'>🛒 Buy</a>
            </div>";
        }
    }
    ?>

    <a class="back-btn" href='dashboard.php'>🔙 Back to Dashboard</a>
</div>

</body>
</html>
