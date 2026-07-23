<?php

session_start();

include("userdb.php");


$msg="";


/* Send OTP */

if(isset($_POST['send']))
{

$email=$_POST['email'];


$check=mysqli_query($conn,

"SELECT * FROM user WHERE email='$email'"

);



if(mysqli_num_rows($check)>0)
{

$otp=rand(100000,999999);


mysqli_query($conn,

"UPDATE user SET otp='$otp'
WHERE email='$email'"

);


$_SESSION['email']=$email;

$_SESSION['otp']=$otp;


$msg="Your OTP is : ".$otp;


}

else
{

$msg="Email Not Registered";

}

}



/* Verify OTP */

if(isset($_POST['verify']))
{

$otp=$_POST['otp'];


if($otp==$_SESSION['otp'])
{

$_SESSION['verified']=true;

$msg="OTP Verified Successfully";


}

else
{

$msg="Wrong OTP";

}

}




/* Update Password */


if(isset($_POST['update']))
{


if(isset($_SESSION['verified']))
{


$password=$_POST['password'];

$email=$_SESSION['email'];



mysqli_query($conn,

"UPDATE user SET password='$password',
otp=NULL

WHERE email='$email'"

);



echo "<script>

alert('Password Updated Successfully');

window.location='login.php';

</script>";


}


else
{

$msg="Verify OTP First";

}


}


?>


<!DOCTYPE html>

<html>

<head>

<title>Forgot Password</title>


<style>

body{

background:#eef2f7;
font-family:Arial;

}


.box{

width:400px;
background:white;
padding:30px;
margin:80px auto;
border-radius:15px;
box-shadow:0 5px 15px #ccc;

}


h2{

text-align:center;
color:#0d47a1;

}


input{

width:100%;
padding:12px;
margin:10px 0;

}


button{

width:100%;
padding:12px;
background:#0d47a1;
color:white;
border:none;
border-radius:6px;

}


.msg{

text-align:center;
margin-top:15px;
color:#d32f2f;

}


</style>


</head>


<body>


<div class="box">


<h2>
Forgot Password
</h2>



<form method="post">


<input type="email"
name="email"
placeholder="Enter Registered Email"
required>


<button name="send">

Send OTP

</button>


</form>



<br>



<form method="post">


<input type="text"
name="otp"
placeholder="Enter OTP">


<button name="verify">

Verify OTP

</button>


</form>



<br>



<form method="post">


<input type="password"
name="password"
placeholder="Enter New Password">


<button name="update">

Update Password

</button>


</form>



<p class="msg">

<?php echo $msg; ?>

</p>



</div>


</body>

</html>