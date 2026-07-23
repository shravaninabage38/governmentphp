<?php
include("admindb.php");

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications"));

$approved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications WHERE status='Approved'"));

$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications WHERE status='Pending'"));

$rejected = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications WHERE status='Rejected'"));

$result = mysqli_query($conn,"
SELECT applications.*, user.name
FROM applications
INNER JOIN user
ON applications.user_id = user.id
ORDER BY apply_date DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Notifications</title>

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

<li onclick="location.href='manageusers.php'">
<i class="fa-solid fa-users"></i>
<span>Manage Users</span>
</li>

<li onclick="location.href='manageschemes.php'">
<i class="fa-solid fa-layer-group"></i>
<span>Manage Schemes</span>
</li>

<li onclick="location.href='adminapplications.php'">
<i class="fa-solid fa-file-lines"></i>
<span>Applications</span>
</li>

<li onclick="location.href='reports.php'">
<i class="fa-solid fa-chart-column"></i>
<span>Reports</span>
</li>

<li class="location.href='notifications.php'">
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
<div class="notify">

<i class="fa-regular fa-bell"></i>

<span><?php echo $pending['total']; ?></span>

</div>

<div>

<h2>Notifications</h2>

<p>Latest Application Notifications</p>

</div>

</div>

<div class="cards">

<div class="card blue">

<div class="icon">
<i class="fa-solid fa-bell"></i>
</div>

<div class="details">
<h2><?php echo $total['total']; ?></h2>
<p>Total Notifications</p>
</div>

</div>

<div class="card green">

<div class="icon">
<i class="fa-solid fa-circle-check"></i>
</div>

<div class="details">
<h2><?php echo $approved['total']; ?></h2>
<p>Approved</p>
</div>

</div>

<div class="card orange">

<div class="icon">
<i class="fa-solid fa-clock"></i>
</div>

<div class="details">
<h2><?php echo $pending['total']; ?></h2>
<p>Pending</p>
</div>

</div>

<div class="card pink">

<div class="icon">
<i class="fa-solid fa-circle-xmark"></i>
</div>

<div class="details">
<h2><?php echo $rejected['total']; ?></h2>
<p>Rejected</p>
</div>

</div>

</div>

<div class="page-header">

<h2>All Notifications</h2>

<a href="notifications.php" class="refreshbtn">

<i class="fa-solid fa-rotate-right"></i>

Refresh

</a>

</div>
<div class="table-box">

<table>

<tr>
    <th>ID</th>
    <th>User</th>
    <th>Scheme</th>
    <th>Apply Date</th>
    <th>Status</th>
    <th>Notification</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['scheme_name']; ?></td>

<td><?php echo $row['apply_date']; ?></td>

<td>

<?php
if($row['status']=="Approved")
{
    echo "<span class='approved'>Approved</span>";
}
elseif($row['status']=="Rejected")
{
    echo "<span class='rejected'>Rejected</span>";
}
else
{
    echo "<span class='pending'>Pending</span>";
}
?>

</td>

<td>

<?php

if($row['status']=="Approved")
{
    echo "<i class='fa-solid fa-circle-check' style='color:green;'></i> Application Approved";
}
elseif($row['status']=="Rejected")
{
    echo "<i class='fa-solid fa-circle-xmark' style='color:red;'></i> Application Rejected";
}
else
{
    echo "<i class='fa-solid fa-clock' style='color:orange;'></i> Application Pending";
}

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>