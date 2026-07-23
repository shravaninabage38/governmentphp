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

"SELECT 

saved_schemes.id AS save_id,

saved_schemes.saved_date,

schemes.*

FROM saved_schemes


INNER JOIN schemes

ON saved_schemes.scheme_id = schemes.id


WHERE saved_schemes.user_id='$user_id'


ORDER BY saved_schemes.id DESC"

);


?>


<!DOCTYPE html>
<html>

<head>

<title>Saved Schemes</title>


<style>

body{

font-family:Arial;
background:#eef3f8;

}


.container{

width:90%;
margin:40px auto;

}


.card{

background:white;
padding:25px;
margin-bottom:20px;
border-radius:15px;
box-shadow:0 5px 15px #ccc;

}


h2{

color:#0d47a1;

}




.btn{
    display:inline-block;
    padding:10px 20px;
    color:white;
    text-decoration:none;
    border-radius:6px;
    margin-right:12px;
}



.view{

background:#1565c0;

}


.remove{

background:#d32f2f;

}
.back{
    text-align:center;
    margin:30px 0;
}


.back a{

    display:inline-block;
    background:#0d47a1;
    color:white;
    padding:12px 35px;
    border-radius:8px;
    text-decoration:none;
    font-size:16px;
    transition:0.3s;

}


.back a:hover{

    background:#1565c0;
    transform:translateY(-2px);

}


</style>

</head>


<body>


<div class="container">


<h1>⭐ Saved Schemes</h1>



<?php


if(mysqli_num_rows($query)>0)

{


while($row=mysqli_fetch_assoc($query))

{


?>


<div class="card">


<h2>

<?php echo $row['scheme_name']; ?>

</h2>


<p>

<b>Category:</b>

<?php echo $row['category']; ?>

</p>



<p>

<b>Eligibility:</b>

<?php echo $row['eligibility']; ?>

</p>



<p>

<b>Benefits:</b>

<?php echo $row['benefits']; ?>

</p>



<p>

Saved Date :

<?php echo $row['saved_date']; ?>

</p>




<a class="btn view"

href="searchscheme.php?id=<?php echo $row['id']; ?>">

View

</a>



<a class="btn remove"

href="remove.php?id=<?php echo $row['save_id']; ?>">

Remove

</a>



</div>


<?php


}

}

else

{


echo "<h3>No Saved Schemes Found</h3>";

}


?>


<br>


<div class="back">

<a href="userdashboard.php">
← Back Dashboard
</a>

</div>


</div>


</body>

</html>