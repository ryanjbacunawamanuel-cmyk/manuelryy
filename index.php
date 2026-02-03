<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project 1_Hunter php</title>
</head>
<body style="font-size: 30px;">
    <?php
        $f_name="Marjo Hunter";
        $age=20;
        $num1=30;
        $num2=60;
        //sum
        $sum=$num1 + $num2;
        //sub
        $sub=$num1 - $num2;
        //mul
        $mult=$num1 * $num2;
        //div
        $div=$num1 / $num2;
        echo "My name is $f_name <br>";
        echo "I am $age years old<br>";
        echo "<br>";
        echo "The variables are $num1 and $num2<br>";
        echo "The total sum of $num1 and $num2 is $sum <br>";
        echo "The total  difference of $num1 and $num2 is $sub <br>";
        echo "The total product of $num1 and $num2 is $mult <br>";
        echo "The total quotient of $num1 and $num2 is $div <br>";
    ?>
</body>
</html>