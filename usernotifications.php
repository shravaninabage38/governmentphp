<?php

session_start();

include("userdb.php");


if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}


$user_id=$_SESSION['user_id'];


$query=mysqli_query($conn,

"SELECT * FROM notifications

WHERE user_id='$user_id'

ORDER BY id DESC"

);


?>


<!DOCTYPE html>
<html>

<head>

<title>Notifications</title>


<style>

body{

font-family:'Segoe UI',sans-serif;
background:#eef3f8;

}


.container{

width:90%;
max-width:900px;
margin:40px auto;

}


.box{

background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px #ccc;

}


h1{

color:#0d47a1;
margin-bottom:25px;

}


.notification{

background:#f8fafc;
border-left:5px solid #0d47a1;
padding:20px;
margin-bottom:15px;
border-radius:10px;

}


.notification p{

font-size:17px;
color:#444;

}


.date{

color:#777;
font-size:14px;
margin-top:10px;

}


.back{

display:inline-block;
margin-top:20px;
background:#0d47a1;
color:white;
padding:12px 25px;
border-radius:8px;
text-decoration:none;

}


.empty{

text-align:center;
padding:40px;
color:#777;

}


</style>


</head>


<body>


<div class="container">


<div class="box">


<h1>
🔔 Notifications
</h1>



<?php


if(mysqli_num_rows($query)>0)

{


while($row=mysqli_fetch_assoc($query))

{


?>


<div class="notification">


<p>

<?php echo $row['message']; ?>

</p>


<div class="date">

<?php echo $row['created_at']; ?>

</div>


</div>


<?php

}

}

else

{


echo "<div class='empty'>No Notifications Available</div>";

}


?>


<a href="userdashboard.php" class="back">

← Back Dashboard

</a>


</div>


</div>


</body>

</html>