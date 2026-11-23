<!-- basic of php  -->
<?php

function add($a,$b)

{

    return $a+$b;

}

?>
 
<!DOCTYPE html>
<html>
<head>
<title>PHP Basic Programming</title>
</head>
<body>
 
<h1 align="center">PHP Basic Programming</h1>
<hr>
 
<h2>1. Print Statement</h2>
 
<?php
 
echo "Hello World";

echo "<br>";

print "Welcome to PHP";
 
?>
 
<hr>
 
<h2>2. Variable Initialization and Print</h2>
 
<?php
 
$integer=100;

$float=25.75;

$string="AIUB";

$boolean=true;
 
echo "Integer = ".$integer."<br>";

echo "Float = ".$float."<br>";

echo "String = ".$string."<br>";

echo "Boolean = ".$boolean."<br>";
 
?>
 
<hr>
 
 
<h2>3. Variable Input and Print</h2>
 
<form method="post">
 
Name:
<input type="text" name="name">
 
<br><br>
 
Age:
<input type="number" name="age">
 
<br><br>
 
<input type="submit" name="submit" value="Submit">
 
</form>
 
<?php
 
if(isset($_POST["submit"]))

{

    $name=$_POST["name"];

    $age=$_POST["age"];
 
    echo "<br>";

    echo "Name : ".$name."<br>";

    echo "Age : ".$age;

}
 
?>
 
<hr>
 
<h2>4. if elseif else</h2>
 
<?php
 
$marks=75;
 
if($marks>=80)

{

    echo "Grade A";

}

elseif($marks>=70)

{

    echo "Grade B";

}

elseif($marks>=60)

{

    echo "Grade C";

}

else

{

    echo "Fail";

}
 
?>
 
<hr>
 
<h2>5. For Loop</h2>
 
<?php
 
for($i=1;$i<=5;$i++)

{

    echo $i."<br>";

}
 
?>
 
<hr>
 
<h2>6. While Loop</h2>
 
<?php
 
$i=1;
 
while($i<5)

{

    echo $i."<br>";

    $i++;

}
 
?>
 
<hr>
 
<h2>7. Do While Loop</h2>
 
<?php
 
$i=0;
 
do

{

    echo $i."<br>";

    $i++;

}

while($i<=5);
 
?>
 
<hr>
 
<h2>8. Function Declaration and Function Call</h2>
 
<?php
 
$result=add(20,30);
 
echo "20 + 30 = ".$result;
 
?>
 
<hr>
 
<p align="center">
 
Copyright &copy; <?php echo date("Y"); ?>
 
</p>
 
</body>
</html>
 