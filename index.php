<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrillBytes | Where Smoke Meets Soul</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="main-container">
        <div class="brand-section">
            <h1 class="logo">Grill<span>Bytes</span></h1>
            <p class="tagline">The ultimate interface for authentic grills and the baddest shawarma in town.</p>
            <div class="features">
                <span>🔥 Charcoal Grilled</span>
                <span>🌯 Extra Spice</span>
                <span>🚀 Fast Delivery</span>
            </div>
        </div>

        <div class="login-box">
            <form action="login.php" method="post">
                <input type="text" name="username" 
                       placeholder="What should the smoke call you? (Username)" 
                       required>

                <input type="password" name="password" 
                       placeholder="The Secret Knock upon our door (Password)" 
                       required>
                
                <button type="submit" class="btn-login">
                    Kindle the Flame & Order
                </button>
                
                <a href="forgot.php" class="forgot-password">
                    Has your memory turned to ash?
                </a>
                
                <hr class="divider">
                
                <div class="signup-container">
                    <a href="signup.php" class="btn-new-account">
                        Join the Fellowship of the Grill
                    </a>
                </div>
            </form>
            <p class="footer-note">Walk in as a <strong>Shadow (Guest)</strong> for immediate pickup.</p>
        </div>
    </div>
</body>
</html>