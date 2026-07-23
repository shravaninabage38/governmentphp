<?php

include("admindb.php");

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM user WHERE id='$id'");

$row=mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$occupation=$_POST['occupation'];
$age=$_POST['age'];

mysqli_query($conn,"UPDATE user SET

name='$name',

email='$email',

mobile='$mobile',

occupation='$occupation',

age='$age'

WHERE id='$id'");

header("Location:manageusers.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit User</title>

<link rel="stylesheet" href="admin.css">

</head>

<body>

<div class="popup" style="display:flex;">

<div class="popup-content">

<h2>Edit User</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $row['name']; ?>">

<input type="email" name="email" value="<?php echo $row['email']; ?>">

<input type="text" name="mobile" value="<?php echo $row['mobile']; ?>">

<input type="text" name="occupation" value="<?php echo $row['occupation']; ?>">

<input type="number" name="age" value="<?php echo $row['age']; ?>">

<input type="submit" name="update" value="Update User" class="savebtn">

</form>

</div>

</div>

</body>

</html>