<html>
<head>
 <title></title>
 </head>
 <body>
 <form method='POST'>
 <h2>Please input your Name:</h2>
<input type="text" name="name">
<br> <h2>Please input your Age:</h2>
<input type="text" name="age">
<br> <h2>Please input your Phone Number:</h2>
<input type="text" name="phone">
<br> <h2>Please input your Address:</h2>
<input type="text" name="add">
<br>
<input type="submit" value="Submit">
</form>
<?php
$name = $_POST['name'];
echo "<h3> Hello $name </h3>";
$age = $_POST['age'];
echo "<h3> Age: $age </h3>";
$phone = $_POST['phone'];
echo "<h3> Phone number: <br> $phone </h3>";
$add = $_POST['add'];
echo "<h3> Address: <br>$add</h3>";
?>
</body>
</html>