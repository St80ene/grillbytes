<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recover Your Tab | GrillBytes</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
        <h2 class="logo">Grill<span>Bytes</span></h2>
        <div class="signup-card">
            <h3>Find Your Account</h3>
            <p>Enter your email or phone number to recover your secret knock.</p>
            <hr>
            <form action="recover_handler.php" method="post">
                <input type="email" name="email" placeholder="Email address" required>
                <div class="actions" style="margin-top: 20px;">
                    <button type="submit" class="btn-login">Search Records</button>
                </div>
            </form>
            <a href="index.php" class="already-account">Back to Entrance</a>
        </div>
    </div>
</body>
</html>