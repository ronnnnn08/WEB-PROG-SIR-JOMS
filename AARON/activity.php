<?php
    $a = 10;
    $b = 20;
    $c = 30;
    $d = 40;

    $sum = $a + $b;
    $difference = $c - $b;
    $product = $a * $d;
    $division = $d / $b;
    $total = $sum + $difference + $product + $division;
    $average = $total / 4;

    echo "The sum of $a and $b is $sum <br>";
    echo "The difference between $c and $b is $difference <br>";
    echo "The product of $a and $d is $product <br>";
    echo "The division of $d by $b is $division <br>";
    echo "The total of all results is $total <br>";
    echo "The average of all results is $average <br>";
?>