<?php
session_start();
require 'db_connect.php'; // Your database connection file

// Ensure only logged-in sellers can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: index.php");
    exit; // Stop the script
}

$error = $success = "";
$seller_id = $_SESSION['user_id'];

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from the form
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $condition = trim($_POST['book_condition']); // This is the value from the dropdown
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);

    // Simple validation to ensure no fields are empty
    if (!empty($title) && !empty($author) && !empty($condition) && !empty($price) && !empty($category)) {

        // Prepare the SQL query. This uses the CORRECT column name 'book_condition'.
        // This will only work after you have completed Step 1 above.
        $stmt = $conn->prepare("
            INSERT INTO books (seller_id, title, author, book_condition, price, status, posted_at, category)
            VALUES (?, ?, ?, ?, ?, 'available', NOW(), ?)
        ");

        if ($stmt) {
            // Bind the variables to the query placeholders
            $stmt->bind_param("isssds", $seller_id, $title, $author, $condition, $price, $category);

            // Execute the query and check if it was successful
            if ($stmt->execute()) {
                $success = "Book posted successfully!";
            } else {
                // THIS IS THE KEY: If it fails, it will tell you the exact database error
                $error = "DATABASE ERROR: The book could not be saved. Error: " . htmlspecialchars($stmt->error);
            }
            $stmt->close();
        } else {
            $error = "Statement preparation failed: " . htmlspecialchars($conn->error);
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post a New Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-color: #f6e7c1;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            background: #fff8e1;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #6d4c41;
            margin-bottom: 25px;
        }
        form input, form select, form button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        form button {
            background-color: #6d4c41;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        form button:hover {
            background-color: #4e342e;
        }
        .msg {
            padding: 12px;
            margin-top: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
        }
        .success { background: #dcedc8; color: #33691e; }
        .error { background: #ffcdd2; color: #b71c1c; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6d4c41;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📚 Post a New Book</h2>

    <?php
    if (!empty($success)) echo "<div class='msg success'>$success</div>";
    if (!empty($error)) echo "<div class='msg error'>$error</div>";
    ?>

    <form method="POST" action="post_book.php">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author Name" required>

        <select name="book_condition" required>
            <option value="">-- Select Book Condition --</option>
            <option value="New">New</option>
            <option value="Like New">Like New</option>
            <option value="Good">Good</option>
            <option value="Fair">Fair</option>
            <option value="Worn">Worn</option>
        </select>

        <input type="number" name="price" placeholder="Price (₹)" step="0.01" required min="0">

        <select name="category" required>
            <option value="">-- Select Book Category --</option>
            <option value="Biography">Biography</option>
            <option value="Self-Help">Self-Help</option>
            <option value="Literature">Literature</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Fantasy">Fantasy</option>
            <option value="Engineering">Engineering</option>
            <option value="Fiction">Fiction</option>
            <option value="Medical">Medical</option>
            <option value="Competitive exam">Competitive exam</option>
            <option value="Children">Children</option>
            <option value="Other">Other</option>
        </select>

        <button type="submit">Post Book</button>
    </form>

    <a class="back-link" href="dashboard.php">🔙 Back to Dashboard</a>
</div>
</body>
</html>