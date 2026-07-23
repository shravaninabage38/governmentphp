<?php
include("admindb.php");

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT applications.*, user.name, user.email, user.mobile, user.age
 FROM applications
 INNER JOIN user ON user.id = applications.user_id
 WHERE applications.id='$id'");

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Application Details</title>
<link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="container">

<h2>Application Details</h2>

<p><b>User Name:</b> <?php echo $row['name']; ?></p>
<p><b>Email:</b> <?php echo $row['email']; ?></p>
<p><b>Mobile:</b> <?php echo $row['mobile']; ?></p>
<p><b>Age:</b> <?php echo $row['age']; ?></p>

<hr>

<p><b>Scheme Name:</b> <?php echo $row['scheme_name']; ?></p>
<p><b>Status:</b> <?php echo $row['status']; ?></p>
<p><b>Apply Date:</b> <?php echo $row['apply_date']; ?></p>

</div>

</body>
</html>