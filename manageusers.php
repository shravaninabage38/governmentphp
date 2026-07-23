<?php
include("admindb.php");

if(isset($_GET['search']))
{

$search=mysqli_real_escape_string($conn,$_GET['search']);

$result=mysqli_query($conn,"SELECT * FROM user
WHERE
name LIKE '%$search%'
OR
email LIKE '%$search%'
OR
mobile LIKE '%$search%'");

}
else
{

$result=mysqli_query($conn,"SELECT * FROM user");

}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Users</title>

<link rel="stylesheet" href="admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="container">

<!-- Sidebar -->

<div class="sidebar">

<div class="logo">

<img src="ashok2.jpeg">

<h2>GOVERNMENT</h2>

<p>SCHEME FINDER SYSTEM</p>

</div>

<ul>

<li onclick="location.href='admindashboard.php'">
<i class="fa-solid fa-house"></i>
<span>Dashboard</span>
</li>

<li onclick="location.href='manageschemes.php'">
<i class="fa-solid fa-layer-group"></i>
<span>Manage Schemes</span>
</li>

<li class="active" onclick="location.href='manageusers.php'">
<i class="fa-solid fa-users"></i>
<span>Manage Users</span>
</li>

<li onclick="location.href='adminapplications.php'">
<i class="fa-solid fa-file-lines"></i>
<span>Applications</span>
</li>

<li onclick="location.href='reports.php'">
<i class="fa-solid fa-chart-column"></i>
<span>Reports</span>
</li>

<li onclick="location.href='notifications.php'">
<i class="fa-regular fa-bell"></i>
<span>Notifications</span>
</li>

<li onclick="location.href='settings.php'">
<i class="fa-solid fa-gear"></i>
<span>Settings</span>
</li>

</ul>

<div class="logout" onclick="location.href='logout.php'">

<i class="fa-solid fa-right-from-bracket"></i>

<span>Logout</span>

</div>

</div>

<!-- Main -->

<div class="main">

<div class="topbar">

<div>

<h2>Manage Users</h2>

<p>View and manage all registered users.</p>

</div>

</div>
<?php

$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM user"));

$male=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM user WHERE gender='Male'"));

$female=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM user WHERE gender='Female'"));

?>
<div class="cards">

<div class="card blue">

<div class="icon">
<i class="fa-solid fa-users"></i>
</div>

<div class="details">
<h2><?php echo $total['total']; ?></h2>
<p>Total Users</p>
</div>

</div>

<div class="card green">

<div class="icon">
<i class="fa-solid fa-mars"></i>
</div>

<div class="details">
<h2><?php echo $male['total']; ?></h2>
<p>Male Users</p>
</div>

</div>

<div class="card pink">

<div class="icon">
<i class="fa-solid fa-venus"></i>
</div>

<div class="details">
<h2><?php echo $female['total']; ?></h2>
<p>Female Users</p>
</div>

</div>

<div class="card orange">

<div class="icon">
<i class="fa-solid fa-user-plus"></i>
</div>

<div class="details">
<h2><?php echo $total['total']; ?></h2>
<p>Registered</p>
</div>

</div>

</div>
<div class="page-header">

<h2>Manage Users</h2>

<div class="header-right">

<form method="GET" class="search-form">

<input
type="text"
name="search"
placeholder="Search User..."
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button type="submit" class="searchbtn">

<i class="fa-solid fa-magnifying-glass"></i>

Search

</button>

</form>

<button class="addbtn" onclick="document.getElementById('popup').style.display='flex'">

<i class="fa-solid fa-user-plus"></i>

Add User
</button>

<a href="manageusers.php" class="refreshbtn">

<i class="fa-solid fa-rotate-right"></i>

Refresh

</a>

</div>

</div>

<p style="color:#666;margin-bottom:15px;">

Total Registered Users :

<b>

<?php echo $total['total']; ?>

</b>

</p>

<div class="table-box">

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Mobile</th>

<th>Age</th>

<th>Gender</th>

<th>Occupation</th>

<th>Status</th>

<th>Action</th>

</tr>
<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['occupation']; ?></td>

<td>

<span class="status active">

Active

</span>

</td>



<td>

<a href="edituser.php?id=<?php echo $row['id']; ?>" class="editbtn">
    <i class="fa-solid fa-pen-to-square"></i>
</a>

<a href="deleteuser.php?id=<?php echo $row['id']; ?>" class="deletebtn"
onclick="return confirm('Delete this user?')">
    <i class="fa-solid fa-trash"></i>
</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

<?php
if(isset($_POST['saveuser']))
{

$name=$_POST['name'];
$age=$_POST['age'];
$email=$_POST['email'];
$occupation=$_POST['occupation'];
$mobile=$_POST['mobile'];
$gender=$_POST['gender'];
$password=$_POST['password'];
$income=$_POST['income'];
$category=$_POST['category'];

mysqli_query($conn,"INSERT INTO user(name,age,email,occupation,mobile,gender,password,annual_income,category)

VALUES

('$name','$age','$email','$occupation','$mobile','$gender','$password','$income','$category')");

echo "<script>

alert('User Added Successfully');

window.location='manageusers.php';

</script>";

}

?>

<div class="popup" id="popup">

<div class="popup-content">

<div class="popup-header">

<h2>Add New User</h2>

<i class="fa-solid fa-xmark" onclick="document.getElementById('popup').style.display='none'"></i>

</div>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="number" name="age" placeholder="Age" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="occupation" placeholder="Occupation" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<select name="gender">

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

<input type="password" name="password" placeholder="Password" required>

<input type="number" name="income" placeholder="Annual Income">

<input type="text" name="category" placeholder="Category">

<input type="submit" name="saveuser" value="Add User" class="savebtn">

</form>

</div>

</div>
</div>

</div>
<script src="admin.js"></script>

</body>

</html>
