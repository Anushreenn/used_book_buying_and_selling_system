<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Add to cart (buyer)
if (isset($_GET['add']) && $role == 'buyer') {
    $book_id = intval($_GET['add']);
    $check = $conn->query("SELECT * FROM cart WHERE buyer_id = $user_id AND book_id = $book_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO cart (buyer_id, book_id) VALUES ($user_id, $book_id)");
    }
    header("Location: dashboard.php");
    exit;
}

// Delete book (seller)
if ($role == 'seller' && isset($_GET['delete'])) {
    $book_id = intval($_GET['delete']);
    $check = $conn->query("SELECT * FROM books WHERE book_id = $book_id AND seller_id = $user_id");
    if ($check && $check->num_rows > 0) {
        $conn->query("DELETE FROM books WHERE book_id = $book_id");
        $conn->query("DELETE FROM cart WHERE book_id = $book_id");
        $conn->query("DELETE FROM wishlist WHERE book_id = $book_id");
        $delete_message = "Book deleted successfully.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Book Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f2e6d9; }
        .navbar { background-color: #6d4c41; color: white; padding: 10px 20px; position: relative; }
        .navbar h2 { margin: 0; font-size: 20px; display: inline-block; }
        .menu-icon { float: right; cursor: pointer; font-size: 26px; }
        .menu { display: none; background: #8d6e63; position: absolute; right: 20px; top: 50px; z-index: 1; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        .menu a { display: block; padding: 10px; color: white; text-decoration: none; border-bottom: 1px solid #795548; }
        .menu a:hover { background: #5d4037; }
        .container { padding: 30px; }
        .link-btn { display: inline-block; padding: 10px 20px; margin: 10px; background-color: #8d6e63; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .link-btn:hover { background-color: #5d4037; }
        .book { padding: 15px; background: #fff8e1; margin-bottom: 15px; border-radius: 6px; box-shadow: 0 0 5px #ccc; }
        .back-btn { margin-bottom: 20px; display: inline-block; padding: 8px 15px; background: #d7ccc8; color: black; border-radius: 5px; text-decoration: none; }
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
    <h2>📚 Dashboard - <?php echo ucfirst($role); ?></h2>
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <div id="menuDropdown" class="menu">
        <a href="dashboard.php">🏠 Dashboard</a>
        <?php if ($role == 'buyer') { ?>
            <a href="wishlist.php">❤️ Wishlist</a>
            <a href="cart.php">🛒 Cart</a>
            <a href="transactions.php">💰 Transactions</a>
            <a href="order_history.php">📦 Order History</a>
        <?php } elseif ($role == 'seller') { ?>
            <a href="post_book.php">➕ Post Book</a>
            <a href="transactions.php">💰 View Transactions</a>
        <?php } ?>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>
<div class="container">
    <a class="back-btn" href="index.php">🔙 Back</a>
    <?php
    if ($role == 'seller') {
        echo "<h3>Welcome Seller!</h3>";
        if (isset($delete_message)) {
            echo "<p style='color:green; font-weight:bold;'>$delete_message</p>";
        }

        echo "<a class='link-btn' href='post_book.php'>➕ Post New Book</a>";
        echo "<a class='link-btn' href='transactions.php'>💰 View Transactions</a>";
        echo "<a class='link-btn' href='logout.php'>🚪 Logout</a>";

        // ✅ Correct column name 'category'
        $books = $conn->query("SELECT book_id, title, author, category, book_condition, price, status 
                               FROM books 
                               WHERE seller_id = $user_id ORDER BY book_id DESC");

        if ($books && $books->num_rows > 0) {
            echo "<h3>Your Posted Books</h3>";
            while ($book = $books->fetch_assoc()) {
                echo "<div class='book'>
                        <strong>{$book['title']}</strong> by {$book['author']}<br>
                        Category: {$book['category']}<br>
                        Condition: {$book['book_condition']}<br>
                        Price: ₹{$book['price']}<br>
                        <strong>Status:</strong> " . ucfirst($book['status']) . "<br><br>
                        <a class='link-btn' href='dashboard.php?delete={$book['book_id']}' 
                           onclick=\"return confirm('Are you sure you want to delete this book?');\">🗑 Delete</a>
                      </div>";
            }
        } else {
            echo "<p>You haven't posted any books yet.</p>";
        }
    }
    elseif ($role == 'buyer') {
        $selected_category = $_GET['category'] ?? '';
        echo "<h3>📖 Available Books</h3>";
        echo '<form method="GET" style="margin-bottom: 20px;">
                <label for="category">📂 Filter by Category:</label>
                <select name="category" onchange="this.form.submit()">
                    <option value="">-- All Categories --</option>
                    <option value="Biography"' . ($selected_category == "Biography" ? " selected" : "") . '>Biography</option>
                    <option value="Self-Help"' . ($selected_category == "Self-Help" ? " selected" : "") . '>Self-Help</option>
                    <option value="Literature"' . ($selected_category == "Literature" ? " selected" : "") . '>Literature</option>
                    <option value="Computer Science"' . ($selected_category == "Computer Science" ? " selected" : "") . '>Computer Science</option>
                    <option value="Fantasy"' . ($selected_category == "Fantasy" ? " selected" : "") . '>Fantasy</option>
                    <option value="Engineering"' . ($selected_category == "Engineering" ? " selected" : "") . '>Engineering</option>
                    <option value="Fiction"' . ($selected_category == "Fiction" ? " selected" : "") . '>Fiction</option>
                    <option value="Medical"' . ($selected_category == "Medical" ? " selected" : "") . '>Medical</option>
                    <option value="Competitive exam"' . ($selected_category == "Competitive exam" ? " selected" : "") . '>Competitive Exam</option>
                    <option value="Children"' . ($selected_category == "Children" ? " selected" : "") . '>Children</option>
                    <option value="Other"' . ($selected_category == "Other" ? " selected" : "") . '>Other</option>
                </select>
            </form>';

        // ✅ Correct column name 'category'
        $query = "
            SELECT b.book_id, b.title, b.author, b.book_condition, b.price, b.category, 
                   u.username, u.email, u.phone 
            FROM books b 
            JOIN users u ON b.seller_id = u.user_id 
            WHERE b.status = 'available'
        ";
        if (!empty($selected_category)) {
            $safe_category = $conn->real_escape_string($selected_category);
            $query .= " AND b.category = '$safe_category'";
        }
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='book'>
                    <strong>{$row['title']}</strong> by {$row['author']} ({$row['book_condition']})<br>
                    Category: {$row['category']}<br>
                    Price: ₹{$row['price']}<br>
                    Seller: {$row['username']} | Email: {$row['email']} | Phone: {$row['phone']}<br><br>
                    <a class='link-btn' href='payment.php?book_id={$row['book_id']}'>🛒 Buy</a>
                    <a class='link-btn' href='view_books.php?wishlist={$row['book_id']}'>❤️ Add to Wishlist</a>
                    <a class='link-btn' href='dashboard.php?add={$row['book_id']}'>➕ Add to Cart</a>
                </div>";
            }
        } else {
            echo "<p>No books found in this category.</p>";
        }
    }
    ?>
</div>
</body>
</html>
