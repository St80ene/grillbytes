<?php
session_start();
if (!isset($_SESSION["user"])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Grill Menu | GrillBytes</title>
    <link rel="stylesheet" href="welcome.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <h1 class="logo" onclick="location.href='welcome.php'" style="cursor:pointer">Grill<span>Bytes</span></h1>
        </div>
        <div class="nav-right">
            <span class="cart-icon">🛒 Cart (0)</span>
            <a href="welcome.php" class="btn-logout-small" style="border-color: #e67e22; color: #e67e22;">Back to Kitchen</a>
        </div>
    </nav>

    <div class="menu-container">
        <h2 class="menu-title">The Master Menu</h2>
        
        <div class="menu-grid">
            <div class="menu-card">
                <div class="food-img">🌯</div>
                <h3>Classic Beef Shawarma</h3>
                <p>Spiced beef, tahini, onions, and parsley in fresh bread.</p>
                <span class="price">$8.50</span>
                <button class="btn-order">Add to Pit</button>
            </div>

            <div class="menu-card">
                <div class="food-img">🔥</div>
                <h3>Mixed Grill Platter</h3>
                <p>Lamb chops, kofta, and chicken shish with grilled veggies.</p>
                <span class="price">$18.00</span>
                <button class="btn-order">Add to Pit</button>
            </div>

            <div class="menu-card">
                <div class="food-img">🥙</div>
                <h3>Chef's Falafel Wrap</h3>
                <p>Crispy falafel with hummus and pickled turnips.</p>
                <span class="price">$7.00</span>
                <button class="btn-order">Add to Pit</button>
            </div>
        </div>
    </div>
</body>
</html>