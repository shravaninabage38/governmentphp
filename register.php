<?php

include("language.php");
include("db.php");


if(isset($_POST['register']))
{

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $age = mysqli_real_escape_string($conn,$_POST['age']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $gender = mysqli_real_escape_string($conn,$_POST['gender']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $occupation = mysqli_real_escape_string($conn,$_POST['occupation']);

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $income = mysqli_real_escape_string($conn,$_POST['income']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);


    $check = mysqli_query($conn,
    "SELECT * FROM user WHERE email='$email'");


    if(mysqli_num_rows($check)>0)
    {

        echo "<script>
        alert('Email already registered!');
        </script>";

    }

    else
    {

        $sql="INSERT INTO user
        (name,age,email,occupation,mobile,gender,password,annual_income,category)

        VALUES

        ('$fullname',
        '$age',
        '$email',
        '$occupation',
        '$mobile',
        '$gender',
        '$password',
        '$income',
        '$category')";


        if(mysqli_query($conn,$sql))
        {

            echo "
            <script>

            alert('Registration Successful');

            window.location='login.php';

            </script>";

            exit();

        }

        else
        {

            echo "
            <script>
            alert('Registration Failed');
            </script>";

        }

    }

}

?>


<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>
<?php echo $lang['title']; ?>
</title>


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

width:1200px;
margin:30px auto;
background:white;
border:3px solid black;

}



.header{

height:90px;
background:#083b7a;
color:white;

display:flex;
align-items:center;
justify-content:center;

font-size:32px;
font-weight:bold;

position:relative;

}



.logo{

width:65px;
height:65px;

border-radius:50%;

object-fit:cover;

position:absolute;

left:25px;

}



.form-container{

padding:40px 60px;

}



.form-container h1{

text-align:center;

font-size:48px;

margin-bottom:40px;

color:#222;

}



.row{

display:flex;

justify-content:space-between;

margin-bottom:25px;

}



.input-group{

width:48%;

}



label{

display:block;

font-size:20px;

font-weight:bold;

margin-bottom:8px;

}



input,select{

width:100%;

height:55px;

padding-left:15px;

font-size:17px;

border:1px solid #ccc;

border-radius:5px;

}



input:focus,
select:focus{

outline:none;

border:1px solid #0d6efd;

}



.register-btn{

text-align:center;

margin-top:30px;

}



.register-btn button{

width:500px;

height:55px;

background:#198754;

color:white;

border:none;

border-radius:5px;

font-size:24px;

cursor:pointer;

}


.register-btn button:hover{

background:#157347;

}



.login{

text-align:center;

margin-top:20px;

font-size:22px;

}


.login a{

color:#0d6efd;

font-weight:bold;

text-decoration:none;

}

</style>

</head>


<body>


<div class="container">


<div class="header">


<img src="ashok.png" class="logo">


<?php echo $lang['title']; ?>


</div>



<div class="form-container">


<h1>
<?php echo $lang['create_account']; ?>
</h1>



<form method="POST">



<div class="row">


<div class="input-group">

<label>
<?php echo $lang['fullname']; ?>
</label>


<input type="text"
name="fullname"
placeholder="<?php echo $lang['enter_fullname']; ?>"
required>


</div>



<div class="input-group">


<label>
<?php echo $lang['age']; ?>
</label>


<input type="number"
name="age"
placeholder="<?php echo $lang['enter_age']; ?>"
required>


</div>


</div>





<div class="row">


<div class="input-group">


<label>
<?php echo $lang['mobile']; ?>
</label>


<input type="text"
name="mobile"
placeholder="<?php echo $lang['enter_mobile']; ?>"
required>


</div>



<div class="input-group">


<label>
<?php echo $lang['gender']; ?>
</label>



<select name="gender" required>


<option value="">
<?php echo $lang['select_gender']; ?>
</option>


<option value="Male">
<?php echo $lang['male']; ?>
</option>


<option value="Female">
<?php echo $lang['female']; ?>
</option>


<option value="Other">
<?php echo $lang['other']; ?>
</option>



</select>


</div>


</div>







<div class="row">


<div class="input-group">


<label>
<?php echo $lang['email']; ?>
</label>



<input type="email"
name="email"
placeholder="<?php echo $lang['enter_email']; ?>"
required>


</div>




<div class="input-group">


<label>
<?php echo $lang['occupation']; ?>
</label>




<select name="occupation" required>


<option value="">
<?php echo $lang['select_occupation']; ?>
</option>



<option value="Student">
<?php echo $lang['student']; ?>
</option>



<option value="Farmer">
<?php echo $lang['farmer']; ?>
</option>



<option value="Employee">
<?php echo $lang['employee']; ?>
</option>



<option value="Business">
<?php echo $lang['business']; ?>
</option>



</select>



</div>


</div>






<div class="row">



<div class="input-group">



<label>
<?php echo $lang['password']; ?>
</label>



<input type="password"
name="password"
placeholder="<?php echo $lang['enter_password']; ?>"
required>



</div>





<div class="input-group">


<label>
<?php echo $lang['income']; ?>
</label>



<input type="number"
name="income"
placeholder="<?php echo $lang['enter_income']; ?>"
required>



</div>



</div>





<div class="row">



<div class="input-group"></div>




<div class="input-group">



<label>
<?php echo $lang['category']; ?>
</label>



<select name="category" required>



<option value="">
<?php echo $lang['select_category']; ?>
</option>



<option value="General">
<?php echo $lang['general']; ?>
</option>



<option value="OBC">
<?php echo $lang['obc']; ?>
</option>



<option value="SC">
<?php echo $lang['sc']; ?>
</option>



<option value="ST">
<?php echo $lang['st']; ?>
</option>



</select>



</div>



</div>
<div class="register-btn">

<button type="submit" name="register">

<?php echo $lang['register']; ?>

</button>

</div>




<div class="login">

<?php echo $lang['already_account']; ?>


<a href="login.php?lang=<?php echo $_SESSION['lang']; ?>">

<?php echo $lang['login']; ?>

</a>


</div>



</form>


</div>


</div>


</body>

</html>