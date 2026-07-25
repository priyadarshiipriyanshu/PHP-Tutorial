<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Tutorial</title>
</head>
<body>
    <div class = "container">
        Hi, I'm Priyanshu Priyadarshi. This is my first PHP website.

    <?php 
        echo "<br>";
        echo "Hello World, This is printed using php."
    ?>

    <!-- Variables in PHP -->
    <?php
    define('pi', 3.14);
        $variable1 = 20;
        $variable2 = 10;
        echo $variable1;
        echo $variable2;

        echo $variable1 + $variable2;
        echo "<br>";
    ?>

    <!-- Operators in PHP -->
     <?php
        // Arithmetic Operators
        echo "The Value of Variable1 + Variable2 is ";
        echo $variable1 + $variable2;
        echo "<br>";

        echo "The Value of Variable1 - Variable2 is ";
        echo $variable1 - $variable2;
        echo "<br>";

        echo "The Value of Variable1 * Variable2 is ";
        echo $variable1 * $variable2;
        echo "<br>";

        echo "The Value of Variable1 / Variable2 is ";
        echo $variable1 / $variable2;
        echo "<br>";
     
        // Assignment Operators
        $newVar = $variable1;
        // $newVar += 1;
        // $newVar -= 1;
        // $newVar *= 2;
        $newVar /= 2;
        echo "The value of new variable is: ";
        echo $newVar;
        echo "<br>";

        // Comparison Operators
        echo "The value of 1==4 is ";
        echo var_dump(1==4);
        echo "<br>";

        echo "The value of 1!=4 is ";
        echo var_dump(1!=4);
        echo "<br>";

        echo "The value of 1>=4 is ";
        echo var_dump(1>=4);
        echo "<br>";

        echo "The value of 1<=4 is ";
        echo var_dump(1<=4);
        echo "<br>";

        // Increment/Decrement Operators
        echo $variable1++;
        echo "<br>";
        echo $variable1;
        // echo $variable1--;
        // echo ++$variable1;
        // echo --$variable1;
        echo "<br>";

        // Logical Operators
        $myVar = (true and true);
        // $myVar = (false and true);
        // $myVar = (true and false);
        // $myVar = (false and false);

        // $myVar = (true or false);

        // $myVar = (true xor true);
        // $myVar = (false xor true);
        // $myVar = (true xor false);
        // $myVar = (false xor false);
        echo "<br>";
        echo var_dump($myVar);
     ?>

     <!-- Data Types in PHP -->
     <?php 
        echo "Data Types <br>";

        $var = "This is String";
        echo var_dump($var);
        echo "<br>";

        $var = 75;
        echo var_dump($var);
        echo "<br>";

        $var = 32.2;
        echo var_dump($var);
        echo "<br>";

        $var = true;
        echo var_dump($var);
        echo "<br>";

        echo pi;
     ?>
        
    </div>
</body>
</html>