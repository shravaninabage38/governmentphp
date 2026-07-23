<?php

session_start();

include("userdb.php");


if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}


$id=$_SESSION['user_id'];


$query=mysqli_query($conn,"SELECT * FROM user WHERE id='$id'");

$user=mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Profile</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Arial,sans-serif;
}


body{

    background:#f1f5f9;

}


/* Main */

.container{

    width:90%;
    max-width:1000px;
    margin:40px auto;

}


/* Profile Box */

.profile-box{

    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);

}



/* Top */

.profile-header{

    background:linear-gradient(135deg,#0d47a1,#1976d2);
    padding:35px;
    color:white;
    display:flex;
    align-items:center;
    gap:30px;

}



.avatar{

    width:120px;
    height:120px;
    background:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:55px;
    color:#0d47a1;

}


.profile-header h1{

    font-size:32px;

}


.profile-header p{

    margin-top:8px;
    font-size:17px;

}



/* Details */

.details{

    padding:35px;

    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;

}



.card{

    background:#f8fafc;
    padding:20px;
    border-radius:12px;
    border-left:5px solid #1976d2;

}


.card h4{

    color:#555;
    margin-bottom:8px;

}


.card p{

    font-size:18px;
    font-weight:600;
    color:#222;

}



/* Buttons */

.buttons{

    text-align:center;
    padding-bottom:30px;

}


.btn{

    display:inline-block;
    padding:13px 30px;
    margin:10px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    background:#0d47a1;
    font-size:16px;
    transition:.3s;

}


.btn:hover{

    background:#1976d2;

}


.logout{

    background:#d32f2f;

}


.logout:hover{

    background:#b71c1c;

}



/* Responsive */

@media(max-width:700px){

.details{

grid-template-columns:1fr;

}


.profile-header{

flex-direction:column;
text-align:center;

}

}


</style>


</head>


<body>


<div class="container">


<div class="profile-box">



<div class="profile-header">


<div class="avatar">

👤

</div>


<div>

<h1>
<?php echo $user['name']; ?>
</h1>


<p>
<?php echo $user['email']; ?>
</p>


<p>
User Profile
</p>


</div>


</div>





<div class="details">


<div class="card">

<h4>📱 Mobile</h4>

<p>
<?php echo $user['mobile']; ?>
</p>

</div>



<div class="card">

<h4>🎂 Age</h4>

<p>
<?php echo $user['age']; ?>
</p>

</div>



<div class="card">

<h4>⚧ Gender</h4>

<p>
<?php echo $user['gender']; ?>
</p>

</div>




<div class="card">

<h4>💼 Occupation</h4>

<p>
<?php echo $user['occupation']; ?>
</p>

</div>



<div class="card">

<h4>💰 Annual Income</h4>

<p>
₹ <?php echo $user['annual_income']; ?>
</p>

</div>



<div class="card">

<h4>📂 Category</h4>

<p>
<?php echo $user['category']; ?>
</p>

</div>


</div>



<div class="buttons">


<a href="editprofile.php" class="btn">
✏ Edit Profile
</a>


<a href="userdashboard.php" class="btn">
🏠 Dashboard
</a>



</div>



</div>


</div>


</body>

</html>