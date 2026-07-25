<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Tutorial</title>
</head>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.container{
    max-width: 80%;
    background-color: rgb(228, 195, 195);
    margin: auto;
    padding: 23px;
}
</style>

<body>
    <div class = "container">
    <h1> Let's learn about PHP </h1>
    <p> Your party status is here </p>

    <?php
    $age = 5;
    if ($age > 18){
        echo "You can go to the party.";
    }
    else if ($age == 15){
        echo "Your age is 15 years old.";
    }
    else {
        echo "You cannot go to the party.";
    }

    // Arrys in PHP
    echo "<br>";
    $languages = array("Python", "Java", "C++", "NodeJS", "PHP" );
    echo $languages[3];
    echo count($languages);
    echo "<br>";

    // Loops in PHP
    // While Loop
    $a = 0;
    while ($a <= 10) {
        echo "<br> The value of a is: ";
        echo $a;
        $a++;
    }

    // Interacting arrays in PHP using While Loop
    $a = 0;
    while ($a < count($languages) ) {
        echo "<br> The value of languages is: ";
        echo $languages[$a];
        $a++;
    }

    // Do-While Loop
    $a = 0;
    do {
        echo "<br> The value of a is: ";
        echo $a;
        $a++;
    } while ($a < 10); 

    // For Loop
    for ($a=0; $a < 10; $a++) { 
        echo "<br> The value of a from the FOR LOOP is: ";
        echo $a;
    }

    //Foreach Loop
    foreach ($languages as $value) {
        echo "<br> The value from Foreach loop is ";
        echo $value;
    }

    //Functions
    function print5() {
        echo "<br> FIVE";
    }
    print5();

    function print_number($number){
        echo "<br>Your number is ";
        echo $number;
    }
    print_number(45);
    print_number(678);
    ?>

    <!-- String is PHP -->
     <?php 
    $str = "This";
    echo $str . "<br>" ;
    $lenn = strlen($str);
    echo "The length of this string is ". $lenn . " . Thank you <br> " ;

    echo "The number of words in this string is ". str_word_count($str). ". Thank you <br>";

    echo "The reverse string is ". strrev($str). ". Thank you <br>";

    echo "The search for is in this string is ". strpos($str, "is"). ". Thank you <br>";

    echo "The replaced string is ". str_replace("is", "at", $str). ". Thank you <br>";
?>
    
</body>
</html>