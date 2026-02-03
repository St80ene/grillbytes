<?php
session_start();
// Security: If the user isn't logged in, redirect them to login page
if (!isset($_SESSION["user"])) {
    header("Location: loginform.php"); // Updated to point to your new index page
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrillBytes - Your Kitchen</title>
    <link rel="stylesheet" href="welcome.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <h1 class="logo">Grill<span>Bytes</span></h1>
            <div class="search-bar">
                <input type="text" placeholder="Search for Shawarma, Grills...">
            </div>
        </div>
        <div class="nav-right">
            <div class="profile-tab">
                <span>Chef <strong><?php echo $_SESSION["user"]; ?></strong></span>
                <a href="logout.php" class="btn-logout-small">Logout</a>
            </div>
        </div>
    </nav>

    <div class="main-layout">
        <aside class="sidebar">
            <ul>
                <li><strong>🔥 Hot Deals</strong></li>
                <li>🌯 Shawarma Menu</li>
                <li>🥩 Sizzling Grills</li>
                <li>🥤 Refreshments</li>
                <li>📜 Order History</li>
            </ul>
        </aside>

        <main class="feed">
            <div class="welcome-card">
                <h2>Welcome back, <?php echo $_SESSION["user"]; ?>!</h2>
                <p>The coals are glowing and the spit is spinning. What are we serving today?</p>
                <div class="actions">
                    <button 
                    onclick="location.href='menu.php'"
                    class="btn-primary">View Menu</button>
                    <button class="btn-secondary">Current Orders</button>
                </div>
            </div>

            <div class="menu-item">
                <div class="item-info">
                    <h3>Signature Beef Shawarma</h3>
                    <p>Double-wrapped, extra tahini, and our secret "Byte" spice blend.</p>
                </div>
                <button class="btn-order">Add to Pit</button>
            </div>
        </main>
    </div>
</body>
</html>