<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];

// Handle Add to Cart
if (isset($_GET['add'])) {
    $book_id = intval($_GET['add']);
    $check = $conn->query("SELECT * FROM cart WHERE buyer_id = $buyer_id AND book_id = $book_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO cart (buyer_id, book_id) VALUES ($buyer_id, $book_id)");
    }
    header("Location: cart.php");
    exit;
}

// Handle individual remove
if (isset($_POST['remove_id'])) {
    $book_id = intval($_POST['remove_id']);
    $conn->query("DELETE FROM cart WHERE buyer_id = $buyer_id AND book_id = $book_id");
    header("Location: cart.php");
    exit;
}

// Handle Buy All
if (isset($_POST['buy_all']) && isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];

    $cart_items = $conn->query("
        SELECT c.book_id, b.seller_id 
        FROM cart c 
        JOIN books b ON c.book_id = b.book_id 
        WHERE c.buyer_id = $buyer_id AND b.status = 'available'
    ");

    while ($item = $cart_items->fetch_assoc()) {
        $book_id = $item['book_id'];
        $seller_id = $item['seller_id'];

        $stmt = $conn->prepare("INSERT INTO transactions (book_id, buyer_id, seller_id, transaction_date, payment_method) VALUES (?, ?, ?, NOW(), ?)");
        $stmt->bind_param("iiis", $book_id, $buyer_id, $seller_id, $payment_method);
        $stmt->execute();

        $conn->query("UPDATE books SET status = 'sold' WHERE book_id = $book_id");
    }

    $conn->query("DELETE FROM cart WHERE buyer_id = $buyer_id");

    echo "<script>alert('All items purchased successfully!'); window.location='order_history.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>🛒 My Cart</title>
    <style>
        body {
            background-color: #fff8e1;
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
        }

        .cart-container {
            max-width: 800px;
            margin: auto;
            background-color: #f3e5ab;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #5d4037;
        }

        .item {
            background-color: #ffe0b2;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 5px solid #ffb300;
            border-radius: 8px;
            position: relative;
        }

        .remove-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #d84315;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .remove-btn:hover {
            background-color: #bf360c;
        }

        .buy-all {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #6d4c41;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            margin-top: 25px;
            cursor: pointer;
        }

        .buy-all:hover {
            background-color: #4e342e;
        }

        .total-price {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #4e342e;
            margin-top: 20px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #5d4037;
            text-decoration: none;
        }

        select {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }

        p {
            text-align: center;
            color: #6d4c41;
        }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>🛒 My Cart</h2>

    <?php
    $result = $conn->query("
        SELECT b.book_id, b.title, b.author, b.price, b.book_condition 
        FROM cart c 
        JOIN books b ON c.book_id = b.book_id 
        WHERE c.buyer_id = $buyer_id AND b.status = 'available'
    ");
    $total_price = 0;

    if ($result->num_rows == 0) {
        echo "<p>Your cart is empty.</p>";
    } else {
        while ($row = $result->fetch_assoc()) {
            $total_price += $row['price'];
            echo "
            <div class='item'>
                <form method='POST'>
                    <input type='hidden' name='remove_id' value='{$row['book_id']}'>
                    <button type='submit' class='remove-btn'>Remove</button>
                </form>
                <strong>{$row['title']}</strong><br>
                Author: {$row['author']}<br>
                Condition: {$row['book_condition']}<br>
                Price: ₹{$row['price']}
            </div>";
        }

        echo "<form method='POST'>";
        echo "<div class='total-price'>Total: ₹" . number_format($total_price, 2) . "</div>";

        echo "<select name='payment_method' required>
                <option value=''>-- Choose Payment Method --</option>
                <option value='UPI'>UPI</option>
                <option value='Net Banking'>Net Banking</option>
                <option value='Credit Card'>Credit Card</option>
                <option value='Debit Card'>Debit Card</option>
                <option value='Cash on Delivery'>Cash on Delivery</option>
              </select>";

        echo "<button type='submit' name='buy_all' class='buy-all'>🛍️ Buy All</button>";
        echo "</form>";
    }
    ?>

    <a class="back-link" href="dashboard.php">🔙 Back to Dashboard</a>
</div>

</body>
</html>
