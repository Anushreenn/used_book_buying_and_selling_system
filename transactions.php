<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transactions</title>
    <style>
        body {
            background: #f2e2c4;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background-color: #6d4c41;
            color: white;
            padding: 10px 20px;
            position: relative;
        }
        .menu-icon {
            float: right;
            font-size: 24px;
            cursor: pointer;
        }
        .menu {
            display: none;
            position: absolute;
            top: 50px;
            right: 20px;
            background: #8d6e63;
            border-radius: 5px;
        }
        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-bottom: 1px solid #795548;
        }
        .menu a:hover {
            background: #5d4037;
        }
        .container {
            padding: 20px;
        }
        .book {
            background: #fff8e1;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            box-shadow: 0 0 5px #ccc;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 15px;
            background: #d7ccc8;
            padding: 8px 15px;
            text-decoration: none;
            color: black;
            border-radius: 4px;
        }
    </style>
    <script>
        function toggleMenu() {
            const menu = document.getElementById("menuDropdown");
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        }
        window.onclick = function(e) {
            if (!e.target.matches('.menu-icon')) {
                const menu = document.getElementById("menuDropdown");
                if (menu) menu.style.display = "none";
            }
        }
    </script>
</head>
<body>
<div class="navbar">
    <h2>💰 Transactions</h2>
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <div class="menu" id="menuDropdown">
        <a href="dashboard.php">🏠 Dashboard</a>
        <?php if ($role == 'buyer') { ?>
            <a href="wishlist.php">❤️ Wishlist</a>
            <a href="transactions.php">💰 Transactions</a>
            <a href="order_history.php">📦 Order History</a>
        <?php } elseif ($role == 'seller') { ?>
            <a href="post_book.php">➕ Post Book</a>
            <a href="transactions.php">💰 Transactions</a>
        <?php } ?>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<div class="container">
    <a class="back-btn" href="dashboard.php">🔙 Back to Dashboard</a>

    <?php
    if ($role == 'buyer') {
        $result = $conn->query("
            SELECT b.title, b.author, b.price, t.transaction_date, t.payment_method
            FROM transactions t
            JOIN books b ON t.book_id = b.book_id
            WHERE t.buyer_id = $user_id
            ORDER BY t.transaction_date DESC
        ");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='book'>
                    <strong>{$row['title']}</strong> by {$row['author']}<br>
                    ₹{$row['price']} | Paid via: {$row['payment_method']}<br>
                    Purchased on: {$row['transaction_date']}
                </div>";
            }
        } else {
            echo "<p>You haven’t made any purchases yet.</p>";
        }
    } elseif ($role == 'seller') {
        $result = $conn->query("
            SELECT b.title, b.author, b.price, t.transaction_date, t.payment_method, u.username AS buyer
            FROM transactions t
            JOIN books b ON t.book_id = b.book_id
            JOIN users u ON t.buyer_id = u.user_id
            WHERE t.seller_id = $user_id
            ORDER BY t.transaction_date DESC
        ");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='book'>
                    <strong>{$row['title']}</strong> by {$row['author']}<br>
                    ₹{$row['price']} | Paid via: {$row['payment_method']}<br>
                    Sold to: {$row['buyer']} on {$row['transaction_date']}
                </div>";
            }
        } else {
            echo "<p>No books sold yet.</p>";
        }
    }
    ?>
</div>
</body>
</html>
