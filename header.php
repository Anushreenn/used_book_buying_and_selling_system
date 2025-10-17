<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Used Book Market</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdf6e3;
        }

        .navbar {
            background-color: #8b4f2f;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .navbar h1 {
            margin: 0;
            font-size: 20px;
        }

        .menu-toggle {
            font-size: 26px;
            cursor: pointer;
            display: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 58px;
                left: 0;
                width: 100%;
                background-color: #8b4f2f;
                padding: 10px 0;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links a {
                padding: 10px 20px;
                border-top: 1px solid rgba(255,255,255,0.2);
            }
        }
    </style>
</head>
<body>
<div class="navbar">
    <h1>📚 Book Market</h1>
    <span class="menu-toggle" onclick="toggleMenu()">☰</span>
    <div class="nav-links" id="navLinks">
        <a href="dashboard.php">Dashboard</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'seller'): ?>
            <a href="post_book.php">Post Book</a>
            <a href="transactions.php">Transactions</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
            <a href="wishlist.php">Wishlist</a>
            <a href="transactions.php">My Orders</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<script>
    function toggleMenu() {
        const nav = document.getElementById('navLinks');
        nav.classList.toggle('active');
    }
</script>
