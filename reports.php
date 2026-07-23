<?php
include("admindb.php");

$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM user"));
$totalSchemes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM schemes"));
$totalApplications = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM applications"));

$male = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM user WHERE gender='Male'"));
$female = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM user WHERE gender='Female'"));

$approved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM applications WHERE status='Approved'"));
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM applications WHERE status='Pending'"));
$rejected = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM applications WHERE status='Rejected'"));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reports</title>

<link rel="stylesheet" href="admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="container">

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

<li class="active">
<i class="fa-solid fa-chart-column"></i>
<span>Reports</span>
</li>
<li onclick="location.href='notifications.php'">
    <i class="fa-solid fa-bell"></i>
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

<div class="main">

<div class="topbar">

<div>
<h2>Reports</h2>
<p>System Analytics Overview</p>
</div>

</div>

<div class="cards">

<div class="card blue">
<div class="icon"><i class="fa-solid fa-users"></i></div>
<div class="details">
<h2><?php echo $totalUsers['total']; ?></h2>
<p>Total Users</p>
</div>
</div>

<div class="card green">
<div class="icon"><i class="fa-solid fa-layer-group"></i></div>
<div class="details">
<h2><?php echo $totalSchemes['total']; ?></h2>
<p>Total Schemes</p>
</div>
</div>

<div class="card orange">
<div class="icon"><i class="fa-solid fa-file-lines"></i></div>
<div class="details">
<h2><?php echo $totalApplications['total']; ?></h2>
<p>Applications</p>
</div>
</div>

<div class="card pink">
<div class="icon"><i class="fa-solid fa-chart-line"></i></div>
<div class="details">
<h2>100%</h2>
<p>System Report</p>
</div>
</div>

</div>

<div class="chart-container">

<div class="chart-box">

<h2>Applications Report</h2>

<canvas id="statusChart"></canvas>

</div>

<div class="chart-box">

<h2>Users Report</h2>

<canvas id="genderChart"></canvas>

</div>

</div>

</div>

</div>

<script>

new Chart(document.getElementById("statusChart"),{

type:'bar',

data:{

labels:["Approved","Pending","Rejected"],

datasets:[{

label:"Applications",

data:[
<?php echo $approved['total']; ?>,
<?php echo $pending['total']; ?>,
<?php echo $rejected['total']; ?>
]

}]

}

});

new Chart(document.getElementById("genderChart"),{

type:'pie',

data:{

labels:["Male","Female"],

datasets:[{

data:[
<?php echo $male['total']; ?>,
<?php echo $female['total']; ?>
]

}]

}

});

</script>

</body>
</html>