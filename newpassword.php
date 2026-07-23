<?php

session_start();

include("userdb.php");


$email=$_SESSION['reset_email'];



if(isset($_POST['update']))
{

$password=$_POST['password'];



$query=mysqli_query($conn,

"UPDATE user

SET password='$password',
otp=NULL

WHERE email='$email'"

);



if($query)
{

echo "<script>

alert('Password Updated Successfully');

window.location='login.php';

</script>";

}


}


?>


<!DOCTYPE html>
<html>

<head>

<title>New Password</title>


<style>

body{

background:#eef2f7;
font-family:Arial;

}


.box{

width:400px;
background:white;
padding:30px;
margin:100px auto;
border-radius:15px;
box-shadow:0 5px 15px #ccc;

}


input,button{

width:100%;
padding:12px;
margin-top:15px;

}


button{

background:#0d47a1;
color:white;
border:none;
border-radius:6px;

}


h2{

text-align:center;

}

</style>


</head>


<body>


<div class="box">


<h2>
Enter New Password
</h2>


<form method="post">


<input type="password"
name="password"
placeholder="Enter New Password"
required>


<button name="update">

Update Password

</button>


</form>


</div>


</body>

</html>