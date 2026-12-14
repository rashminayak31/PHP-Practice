<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=div, initial-scale=1.0">
    <title>PHP Practice</title>
</head>
<body>
    <div class="container">
    This is my PHP Page
    <br></br>
    <?php 
    echo "Hello SAIL & This one is printed using PHP  ";
    echo "<br>";
    
    //Single line comment -to add info
/*
This 
is
a 
multi
line 
comment
    */
 $variable1 = 20; echo "<br>";

 $variable2 = 10; echo "<br>";

 echo $variable1; echo "<br>";

 echo $variable2; echo "<br>";


 //echo $variable1 + $variable2; echo "<br>";

 //Operator in PHP
 
 //Arithmetic Operator
 echo"The value of variable1 + variable2 is "; 
 echo "<br>";

 echo$variable1 + $variable2; echo "<br>";

 echo"The value of variable1 - variable2 is "; 
 echo "<br>";

 echo$variable1 - $variable2; echo "<br>";

 echo"The value of variable1 * variable2 is "; 
 echo "<br>";

 echo$variable1 * $variable2; echo "<br>";

 echo"The value of variable1 / variable2 is "; 
 echo "<br>";

 echo$variable1 / $variable2; echo "<br>";

 //Assignment Operator
 $newVar = $variable1;
 echo "The value of new variable is  ";
 echo $newVar;
 echo "<br>";

 //Logical Operator
 //Comparison Operator
 //Increment/Decrement Operator
    ?>
     <?php 
    echo "Hello SAIL again";
    ?>
    </div>
</body>
</html>