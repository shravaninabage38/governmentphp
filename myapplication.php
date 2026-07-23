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

"SELECT * FROM applications 
WHERE user_id='$user_id'
ORDER BY id DESC"

);


?>


<!DOCTYPE html>
<html>

<head>

<title>My Applications</title>


<style>


*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}


body{

background:#f1f5f9;

}



.container{

width:90%;
max-width:1000px;
margin:40px auto;

}



.box{

background:white;
border-radius:15px;
box-shadow:0 8px 20px rgba(0,0,0,.15);
overflow:hidden;

}



.header{

background:#0d47a1;
color:white;
padding:25px;
text-align:center;

}


.header h2{

font-size:28px;

}



table{

width:100%;
border-collapse:collapse;

}



th{

background:#1976d2;
color:white;
padding:15px;

}


td{

padding:15px;
text-align:center;
border-bottom:1px solid #ddd;

}



tr:hover{

background:#f5f5f5;

}



/* Status */


.status{

padding:7px 15px;
border-radius:20px;
font-weight:bold;

}


.approved{

background:#c8e6c9;
color:green;

}


.pending{

background:#fff3cd;
color:#856404;

}


.rejected{

background:#ffcdd2;
color:red;

}



.btn{

display:inline-block;
margin:25px;
padding:12px 25px;
background:#0d47a1;
color:white;
text-decoration:none;
border-radius:7px;

}


.btn:hover{

background:#1976d2;

}



</style>


</head>


<body>



<div class="container">


<div class="box">



<div class="header">

<h2>
📄 My Applications
</h2>

</div>




<table>


<tr>

<th>Sr No</th>

<th>Scheme Name</th>

<th>Status</th>

<th>Apply Date</th>


</tr>



<?php


if(mysqli_num_rows($query)>0)
{


$i=1;


while($row=mysqli_fetch_assoc($query))

{


$status=$row['status'];

?>


<tr>


<td>
<?php echo $i++; ?>
</td>


<td>
<?php echo $row['scheme_name']; ?>
</td>



<td>


<?php


if($status=="Approved")
{

echo "<span class='status approved'>Approved</span>";

}

else if($status=="Rejected")
{

echo "<span class='status rejected'>Rejected</span>";

}

else
{

echo "<span class='status pending'>Pending</span>";

}


?>


</td>



<td>

<?php echo $row['apply_date']; ?>

</td>


</tr>



<?php

}

}

else

{


?>


<tr>

<td colspan="4">

No Applications Found

</td>

</tr>


<?php

}


?>


</table>



<center>

<a href="userdashboard.php" class="btn">

⬅ Back Dashboard

</a>

</center>



</div>


</div>



</body>

</html>