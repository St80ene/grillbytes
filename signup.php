<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Pit - GrillBytes Sign Up</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="container">
        <h2 class="logo">Grill<span>Bytes</span></h2>
        
        <div class="signup-card">
            <h3>Create a Chef Account</h3>
            <p>Join the community for exclusive grills and faster shawarma checkout.</p>
            <hr>
            
            <form action="signup_handler.php" method="post">
                <div class="row">
                    <input type="text" name="firstname" placeholder="First name" required>
                    <input type="text" name="surname" placeholder="Surname" required>
                </div>
                
                <input type="email" name="email" placeholder="Email address" required>
                
                <input type="password" name="password" placeholder="Create Secret Knock (Password)" required>
                
                <div class="birthday-section">
                    <label>Date of Birth (For Birthday Treats! 🌯)</label>
                    <div class="row">
                        <select name="day">
                            <?php for($i=1; $i<=31; $i++) echo "<option value='$i'>$i</option>"; ?>
                        </select>
                        <select name="month">
                            <option>Jan</option><option>Feb</option><option>Mar</option>
                            <option>Apr</option><option>May</option><option>Jun</option>
                            <option>Jul</option><option>Aug</option><option>Sep</option>
                            <option>Oct</option><option>Nov</option><option>Dec</option>
                        </select>
                        <select name="year">
                            <?php for($i=2026; $i>=1920; $i--) echo "<option value='$i'>$i</option>"; ?>
                        </select>
                    </div>
                </div>

                <p class="terms">
                    By clicking Sign Up, you agree to our Sizzling Terms and our Spice Privacy Policy.
                </p>

                <button type="submit" class="btn-signup">Join the Pit</button>
            </form>
            
            <a href="index.php" class="already-account">Already part of the kitchen? Log in</a>
        </div>
    </div>
</body>
</html>