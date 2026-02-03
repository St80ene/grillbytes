<?php

session_start();


    $username = $email = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = validate_input($_POST["username"]);
        $email = validate_input($_POST["email"]);

        // Store username and email in session
        $_SESSION["user"] = $surname;
        $_SESSION["mail"] = $email;

        echo "Session variables are set.";

        // Redirect to welcome page
        header("Location: welcome.php");
        exit();
    }

    function validate_input($string) {
        $string = trim($string);
        $string = stripslashes($string);
        $string = htmlspecialchars($string);
        return $string;
    }
    ?>