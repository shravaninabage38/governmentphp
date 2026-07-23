<?php

include("admindb.php");

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM schemes WHERE id='$id'");

$row=mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{

$schemename=$_POST['schemename'];

$category=$_POST['category'];

$status=$_POST['status'];

mysqli_query($conn,"UPDATE schemes SET

scheme_name='$schemename',

category='$category',

description='$description',

eligibility='$eligibility',

benefits='$benefits',

last_date='$lastdate',

status='$status'

WHERE id='$id'");

header("Location: manageschemes.php");

}

?>

<html>

<head>

<title>Edit Scheme</title>
<link rel="stylesheet" href="admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<div class="main">

<div class="page-header">

<div>

<h2>Edit Scheme</h2>

<p>Update scheme information.</p>

</div>

</div>

<div class="edit-box">

<form method="POST">

<input type="text"

name="schemename"

value="<?php echo $row['scheme_name']; ?>">

<br><br>

<input type="text"

name="category"

value="<?php echo $row['category']; ?>">

<br><br>

<textarea
name="description"
rows="4"
placeholder="Description"><?php echo $row['description']; ?></textarea>

<br><br>

<textarea
name="eligibility"
rows="4"
placeholder="Eligibility"><?php echo $row['eligibility']; ?></textarea>

<br><br>

<textarea
name="benefits"
rows="4"
placeholder="Benefits"><?php echo $row['benefits']; ?></textarea>

<br><br>

<input
type="date"
name="lastdate"
value="<?php echo $row['last_date']; ?>">

<br><br>

<input type="text"

name="status"

value="<?php echo $row['status']; ?>">

<br><br>
<select name="status">

<option value="Active"
<?php if($row['status']=="Active") echo "selected"; ?>>

Active

</option>

<option value="Inactive"
<?php if($row['status']=="Inactive") echo "selected"; ?>>

Inactive

</option>

</select>
<input
type="submit"
name="update"
value="Update Scheme"
class="updatebtn">

</form>

</div>

</div>

</body>

</html>