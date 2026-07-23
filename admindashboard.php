<?php
include("admindb.php");
?>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet" href="admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="container">

<!-- Sidebar Start -->

<div class="sidebar">

<div class="logo">

<img src="ashok2.jpeg">

<h2>GOVERNMENT</h2>

<p>SCHEME FINDER SYSTEM</p>

</div>

<ul>

<li class="<?php if(basename($_SERVER['PHP_SELF'])=='admin.php') echo 'active'; ?>"
onclick="location.href='admin.php'">

<i class="fa-solid fa-house"></i>

<span>Dashboard</span>

</li>

<li onclick="location.href='manageschemes.php'">

<i class="fa-solid fa-layer-group"></i>

<span>Manage Schemes</span>

</li>
<li onclick="location.href='manageusers.php'">

<i class="fa-solid fa-users"></i>

<span>Manage Users</span>

</li>

<li class="<?php if(basename($_SERVER['PHP_SELF'])=='adminapplications.php') echo 'active'; ?>"
onclick="location.href='adminapplications.php'">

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

<span class="badge">5</span>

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

<!-- Sidebar End -->

<!-- Main Start -->

<div class="main">

<!-- Header -->

<div class="topbar">

<div class="left">

<i class="fa-solid fa-bars menu"></i>

<div>

<h2>Welcome, Admin 👋</h2>

<p>Here's what's happening today.</p>

</div>

</div>

<div class="search">
    <input type="text" placeholder="Search schemes, users, applications...">
</div>

<div class="right">
<div class="theme-toggle">

<i class="fa-solid fa-moon" id="themeicon"></i>

</div>
<div class="box">

<i class="fa-regular fa-clock"></i>

<div>

<h3 id="time"></h3>

<p id="date"></p>

</div>

</div>

<div class="box">

<i class="fa-solid fa-location-dot"></i>

<div>

<h4>Your IP Address</h4>

<p>192.168.1.105</p>

</div>

</div>

<div class="notify">

<i class="fa-regular fa-bell"></i>

<span>5</span>

</div>

<div class="profile">

<img src="user.png">

<i class="fa-solid fa-angle-down"></i>

</div>

</div>

</div>

<!-- पुढे cards add करणार -->
<!-- Dashboard Cards Start -->

<div class="cards">

<div class="card blue">

<div class="icon">
<i class="fa-solid fa-users"></i>
</div>

<div class="details">
<h2><?php echo $user['total']; ?></h2>
<p>Total Users</p>
</div>

</div>

<div class="card green">

<div class="icon">
<i class="fa-solid fa-layer-group"></i>
</div>

<div class="details">
<h2><?php echo $scheme['total']; ?></h2>
<p>Total Schemes</p>
</div>

</div>

<div class="card orange">

<div class="icon">
<i class="fa-solid fa-file-lines"></i>
</div>

<div class="details">
<h2><?php echo $app['total']; ?></h2>
<p>Applications</p>
</div>

</div>

<div class="card purple">

<div class="icon">
<i class="fa-solid fa-circle-check"></i>
</div>

<div class="details">
<h2><?php echo $approved['total']; ?></h2>
<p>Approved</p>
</div>

</div>

<div class="card red">

<div class="icon">
<i class="fa-solid fa-clock"></i>
</div>

<div class="details">
<h2><?php echo $pending['total']; ?></h2>
<p>Pending</p>
</div>

</div>

</div>

<!-- Dashboard Cards End -->
<!-- Charts Section Start -->

<div class="chart-container">

    <!-- Left Chart -->

    <div class="chart-box">

        <div class="chart-header">

            <h2>Application Overview</h2>

            <select>

                <option>Monthly</option>

                <option>Weekly</option>

                <option>Yearly</option>

            </select>

        </div>

        <canvas id="lineChart"></canvas>

    </div>

    <!-- Right Chart -->

    <div class="chart-box small-chart">

        <h2>Application Status</h2>

        <canvas id="pieChart"></canvas>

    </div>

</div>

<!-- Charts Section End -->
<!-- Bottom Section Start -->

<div class="bottom-section">

    <!-- Recent Applications -->

    <div class="table-box">

        <div class="title">
            <h2>Recent Applications</h2>
            <button>View All</button>
        </div>

        <table>

            <tr>
                <th>Application ID</th>
                <th>Name</th>
                <th>Scheme</th>
                <th>Status</th>
            </tr>
<?php

while($row=mysqli_fetch_assoc($recent))
{

?>

<tr>

<td>#APP<?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['scheme_name']; ?></td>

<td>

<?php

if($row['status']=="Approved")
{
echo "<span class='approved'>Approved</span>";
}
elseif($row['status']=="Pending")
{
echo "<span class='pending'>Pending</span>";
}
else
{
echo "<span class='rejected'>Rejected</span>";
}

?>

</td>

</tr>

<?php

}

?>
        </table>

    </div>

    <!-- Quick Actions -->

    <div class="action-box">

        <h2>Quick Actions</h2>

        <button onclick="location.href='manageschemes.php'">
<i class="fa-solid fa-plus"></i>
Add Scheme
</button>

        <button onclick="location.href='manageusers.php'">
<i class="fa-solid fa-users"></i>
Manage Users
</button>

        <button onclick="location.href='adminapplications.php'">
<i class="fa-solid fa-file-lines"></i>
View Applications
</button>

        <button onclick="location.href='reports.php'">
<i class="fa-solid fa-chart-column"></i>
Generate Report
</button>

        <button onclick="location.href='notifications.php'">
<i class="fa-solid fa-bell"></i>
Notifications
</button>

    </div>

</div>

<!-- Bottom Section End -->
</div>

</div>

<script src="admin.js"></script>

</body>

</html>