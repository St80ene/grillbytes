<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biography</title>
</head>
<body>
    <?php
    $name = "Lucius";
    
    // print "<h1>Hello $name</h1>";
    // print '<h1>Hello ' . $name . '</h1>';
    // print '<p> This is a paragraph about ... '.$name.'</p>';
    # print "<p> This is a paragraph about ... $name</p>";
    // echo "<p> Thus is a a story about Juliet and $name and neighbors all around ...... </p>";

    function greet() {
        $names = "Lucius the Conqueror";
        print "Hello World! my name is $names ";
    };

    // greet();



    echo "Hello World. My name is $name";
    echo ' Hello world. My namei is ' .$name;
    ?>

    <h1>This is a Heading</h1>
    <!-- <script>
        console.log('This is a javascript log text in a php file, using the HTML tag called script, for writing Javascript in HTML');
        
    </script> -->

    
    
</body>
</html>