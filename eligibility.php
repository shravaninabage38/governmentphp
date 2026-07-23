<?php
session_start();
include("userdb.php");

$scheme = "";

if(isset($_GET['scheme']))
{
    $scheme = mysqli_real_escape_string($conn,$_GET['scheme']);

    $sql = "SELECT * FROM schemes
            WHERE scheme_name LIKE '%$scheme%'
            OR category LIKE '%$scheme%'";

    $result = mysqli_query($conn,$sql);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Eligibility Check</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="header">
<img src="ashok.jpeg" class="logo">
<h2>GOVERNMENT SCHEME FINDER SYSTEM</h2>
</div>

<div class="container">

<h1>Check Your Eligibility</h1>

<?php

if(isset($result))
{
    if(mysqli_num_rows($result)>0)
    {
        while($row=mysqli_fetch_assoc($result))
        {
?>

<div style="border:1px solid #ccc;padding:20px;border-radius:8px;margin-bottom:20px;background:#f8f8f8;">

<h2><?php echo $row['scheme_name']; ?></h2>

<p><b>Category :</b> <?php echo $row['category']; ?></p>

<p><b>Description :</b> <?php echo $row['description']; ?></p>

<p><b>Benefits :</b> <?php echo $row['benefits']; ?></p>

<p><b>Eligibility :</b> <?php echo $row['eligibility']; ?></p>

<p><b>Last Date :</b> <?php echo $row['last_date']; ?></p>

</div>

<?php
        }
    }
    else
    {
        echo "<h3 style='color:red;'>No Scheme Found</h3>";
    }
}
?>

<form action="check.php" method="POST">

<input type="hidden" name="scheme" value="<?php echo $scheme; ?>">

<div class="row">

<div class="box">
<label>Age</label>
<input type="number" name="age" required>
</div>

<div class="box">
<label>Occupation</label>
<select name="occupation" required>

<option>Student</option>
<option>Farmer</option>
<option>Employee</option>
<option>Business</option>
<option>Unemployed</option>

</select>
</div>

</div>

<div class="row">

<div class="box">
<label>Annual Income</label>
<input type="number" name="income" required>
</div>

<div class="box">
<label>Category</label>

<select name="category" required>

<option>General</option>
<option>OBC</option>
<option>SC</option>
<option>ST</option>
<option>EWS</option>

</select>

</div>

</div>

<div class="row">

<div class="box">
<label>State</label>

<select name="state">

<option>Maharashtra</option>
<option>Gujarat</option>
<option>Karnataka</option>
<option>Goa</option>

</select>

</div>

<div class="box">
<label>Disability</label>

<select name="disability">

<option>No</option>
<option>Yes</option>

</select>

</div>

</div>

<div class="btn">

<input type="submit"
value="Check Eligibility"
class="check-btn">

</div>

</form>

</div>

</body>
</html>