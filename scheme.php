
<?php
include("userdb.php");
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';
?>
<!DOCTYPE html>
<html>
<head>
<title>Government Schemes</title>
<style>
body{font-family:Arial;background:#eef2f7;}
.container{width:90%;margin:30px auto;}
.card{
background:white;
padding:20px;
margin-bottom:15px;
border-radius:8px;
box-shadow:0 0 10px #ccc;
}
</style>
</head>
<body>

<div class="container">

<h1>

<?php
if($lang=="mr")
{
    echo "सर्व सरकारी योजना";
}
elseif($lang=="hi")
{
    echo "सभी सरकारी योजनाएं";
}
else
{
    echo "All Government Schemes";
}
?>

</h1>
<?php

$data=mysqli_query($conn,"SELECT * FROM schemes WHERE status='Active'");

while($row=mysqli_fetch_assoc($data))
{
?>

<div class="card">

<h2>
<?php
if($lang=="mr")
{
    echo $row['scheme_name_mr'];
}
elseif($lang=="hi")
{
    echo $row['scheme_name_hi'];
}
else
{
    echo $row['scheme_name'];
}
?>
</h2>

<p>
<b>
<?php
if($lang=="mr")
{
    echo "श्रेणी";
}
elseif($lang=="hi")
{
    echo "श्रेणी";
}
else
{
    echo "Category";
}
?>
</b>

<?php

if($lang=="mr")
{
    echo $row['category_mr'];
}
elseif($lang=="hi")
{
    echo $row['category_hi'];
}
else
{
    echo $row['category'];
}

?>

</p>
<p>
<?php
if($lang=="mr")
{
    echo $row['description_mr'];
}
elseif($lang=="hi")
{
    echo $row['description_hi'];
}
else
{
    echo $row['description'];
}
?>
</p>

<a href="schemedetails.php?id=<?php echo $row['id']; ?>&lang=<?php echo $lang; ?>">

<?php
if($lang=="mr")
{
    echo "तपशील पहा";
}
elseif($lang=="hi")
{
    echo "विवरण देखें";
}
else
{
    echo "View Details";
}
?>

</a>

</div>

<?php
}
?>

<br>

<a href="home.php">Back Home</a>

</div>

</body>
</html>