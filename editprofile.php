<?php

session_start();

include("userdb.php");


if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}


$id=$_SESSION['user_id'];


// Update Profile

if(isset($_POST['update']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$occupation=$_POST['occupation'];
$income=$_POST['annual_income'];
$category=$_POST['category'];



$query=mysqli_query($conn,

"UPDATE user SET 
name='$name',
email='$email',
mobile='$mobile',
age='$age',
gender='$gender',
occupation='$occupation',
annual_income='$income',
category='$category'

WHERE id='$id'"

);



if($query)
{
    header("Location:profile.php");
    exit();
}


}




// Fetch User Data

$result=mysqli_query($conn,"SELECT * FROM user WHERE id='$id'");

$user=mysqli_fetch_assoc($result);



?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Profile</title>


<style>


*{

margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',Arial;

}



body{

background:#f1f5f9;

}



.container{

width:90%;
max-width:900px;
margin:40px auto;

}



.form-box{

background:white;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
overflow:hidden;

}



.header{

background:linear-gradient(135deg,#0d47a1,#1976d2);
color:white;
padding:25px;
text-align:center;

}



.header h2{

font-size:30px;

}




.form{

padding:35px;

display:grid;
grid-template-columns:repeat(2,1fr);
gap:20px;

}



.input-box{

display:flex;
flex-direction:column;

}



.input-box label{

font-weight:600;
margin-bottom:8px;
color:#333;

}



.input-box input,
.input-box select{

padding:12px;
border-radius:8px;
border:1px solid #ccc;
font-size:16px;

}



.input-box input:focus,
.input-box select:focus{

outline:none;
border-color:#1976d2;

}





.buttons{

text-align:center;
padding-bottom:30px;

}



.btn{

padding:13px 35px;
border:none;
border-radius:8px;
background:#0d47a1;
color:white;
font-size:16px;
cursor:pointer;
margin:10px;

}



.btn:hover{

background:#1976d2;

}




.back{

background:#555;

}



@media(max-width:700px){

.form{

grid-template-columns:1fr;

}

}



</style>


</head>


<body>


<div class="container">


<div class="form-box">


<div class="header">

<h2>
✏ Edit Profile
</h2>

</div>




<form method="POST">


<div class="form">



<div class="input-box">

<label>Name</label>

<input type="text" name="name"
value="<?php echo $user['name']; ?>">

</div>




<div class="input-box">

<label>Email</label>

<input type="email" name="email"
value="<?php echo $user['email']; ?>">

</div>




<div class="input-box">

<label>Mobile</label>

<input type="text" name="mobile"
value="<?php echo $user['mobile']; ?>">

</div>




<div class="input-box">

<label>Age</label>

<input type="number" name="age"
value="<?php echo $user['age']; ?>">

</div>




<div class="input-box">

<label>Gender</label>

<select name="gender">


<option>
<?php echo $user['gender']; ?>
</option>

<option>Male</option>

<option>Female</option>

<option>Other</option>


</select>

</div>





<div class="input-box">

<label>Occupation</label>


<select name="occupation">


<option>
<?php echo $user['occupation']; ?>
</option>

<option>Student</option>

<option>Farmer</option>

<option>Employee</option>

<option>Business</option>

<option>Unemployed</option>


</select>


</div>





<div class="input-box">

<label>Annual Income</label>

<input type="text" name="annual_income"
value="<?php echo $user['annual_income']; ?>">


</div>




<div class="input-box">

<label>Category</label>

<select name="category">


<option>
<?php echo $user['category']; ?>
</option>

<option>General</option>

<option>OBC</option>

<option>SC</option>

<option>ST</option>


</select>


</div>



</div>



<div class="buttons">


<button name="update" class="btn">

💾 Save Changes

</button>



<a href="profile.php" class="btn back">

⬅ Back

</a>


</div>



</form>



</div>


</div>



</body>

</html>