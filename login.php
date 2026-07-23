<?php

include("language.php");
include("userdb.php");

$msg="";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE email='$email' OR mobile='$email'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0)
    {
        $row = mysqli_fetch_assoc($result);

        if($password == $row['password'])
        {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['name'];
            $_SESSION['email'] = $row['email'];

            header("Location:userdashboard.php");
            exit();
        }
        else
        {
            $msg="Wrong Password";
        }
    }
    else
    {
        $msg="User Not Found";
    }
}

?>


<!DOCTYPE html>
<html>

<head>

<title><?php echo $lang['title']; ?></title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#eef2f7;
}


.container{

width:750px;
margin:50px auto;
background:white;
border:3px solid black;
border-radius:10px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,.25);

}


/* Header */

.header{

background:linear-gradient(to right,#003b7a,#0056b3);
color:white;
padding:15px;
font-size:25px;
font-weight:bold;
display:flex;
align-items:center;
justify-content:center;
gap:20px;

}


.header img{

width:65px;
height:65px;
border-radius:50%;
object-fit:cover;
border:2px solid white;

}



/* Form */

.form-box{

width:500px;
margin:40px auto;

}


h1{

text-align:center;
font-size:40px;

}


.sub{

text-align:center;
margin:15px;
color:#555;

}


label{

display:block;
font-weight:bold;
margin-top:15px;

}


input{

width:100%;
padding:13px;
margin-top:8px;
border:1px solid #ccc;
border-radius:6px;

}


button{

width:100%;
padding:13px;
margin-top:25px;
background:#0d6efd;
color:white;
border:none;
border-radius:6px;
font-size:20px;
font-weight:bold;
cursor:pointer;

}


button:hover{

background:#0056d6;

}


.register{

text-align:center;
margin-top:20px;
font-size:18px;

}


a{

color:#0d6efd;
text-decoration:none;
font-weight:bold;

}


.msg{

text-align:center;
color:red;
font-weight:bold;
margin-top:10px;

}
.forgot{

display:block;
text-align:center;
margin-top:15px;
color:#0d47a1;
text-decoration:none;
font-size:16px;

}


.forgot:hover{

text-decoration:underline;

}


</style>

</head>


<body>


<div class="container">


<div class="header">

<img src="ashok.jpeg">

<span>
<?php echo $lang['title']; ?>
</span>

</div>



<div class="form-box">


<h1>
<?php echo $lang['welcome']; ?>
</h1>


<p class="sub">
<?php echo $lang['login_account']; ?>
</p>



<p class="msg">
<?php echo $msg; ?>
</p>



<form method="POST">


<label>
<?php echo $lang['email_mobile']; ?>
</label>


<input type="text"
name="email"
placeholder="<?php echo $lang['enter_email']; ?>"
required>



<label>
<?php echo $lang['password']; ?>
</label>


<input type="password"
name="password"
placeholder="<?php echo $lang['enter_password']; ?>"
required>



<button name="login">

<?php echo $lang['login']; ?>

</button>


</form>
<a href="forgetpassword.php">
Forgot Password?
</a>



<div class="register">

<?php echo $lang['newuser']; ?>

<a href="register.php?lang=<?php echo $_SESSION['lang']; ?>">

<?php echo $lang['register_here']; ?>

</a>


</div>



</div>


</div>


</body>

</html>