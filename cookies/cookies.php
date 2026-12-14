<?php
 
if(isset($_POST["name"]))
{
    $name=$_POST["name"];
 
    setcookie("username",$name,time()+60);
 
    echo "Cookie Created Successfully!<br>";
}
 
if(isset($_COOKIE["username"]))
{
    echo "Welcome ".$_COOKIE["username"];
}
else
{
    echo "No cookie found.";
}
 
?>
 
<form method="post">
 
    Enter Name:
<input type="text" name="name">
 
    <input type="submit" value="Save">
 
</form>