<?php
session_start();


include("userdb.php");

   if(!isset($_SESSION['user_id']))
{
    header("Location:userdashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];

function getUserIP()
{
    if(!empty($_SERVER['HTTP_CLIENT_IP']))
        return $_SERVER['HTTP_CLIENT_IP'];

    if(!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
        return $_SERVER['HTTP_X_FORWARDED_FOR'];

    return $_SERVER['REMOTE_ADDR'];
}

$ip = getUserIP();

$applied = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM applications WHERE user_id='$user_id'"));

$approved = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM applications WHERE user_id='$user_id' AND status='Approved'"));

$pending = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM applications WHERE user_id='$user_id' AND status='Pending'"));

$rejected = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM applications WHERE user_id='$user_id' AND status='Rejected'"));
?>

<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>User Dashboard</title>

<link rel="stylesheet" href="user.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body id="body">

<div class="container">

<!-- Sidebar -->

<div class="sidebar">

<div class="logo">

<img src="ashok2.jpeg">

<h2>Government<br>Scheme Finder System</h2>

</div>

<ul>

<li class="active">
<i class="fa-solid fa-house"></i>
<span>Dashboard</span>
</li>

<li>
<a href="searchscheme.php" style="text-decoration:none;color:white;">
<i class="fa-solid fa-magnifying-glass"></i>	
<span>Search Schemes</span>
</a>
</li>

<li>
<a href="eligibility.php" style="text-decoration:none;color:white;">
<i class="fa-solid fa-square-check"></i>
<span>Eligibility Check</span>
</a>
</li>
<li>
    <a href="myapplication.php"  style="text-decoration:none;color:white;">
        <i class="fa-solid fa-file"></i>
        <span> My Applications</span>
    </a>
</li>

<li>
<a href="savescheme.php" style="text-decoration:none;color:white;">

<i class="fa-regular fa-bookmark"></i>
<span>Save Schemes</span>
</a>
</li>

<li>
<a href="usernotifications.php" style="text-decoration:none;color:white;">
<i class="fa-regular fa-bell"></i>
<span>Notifications</span>
</a>
</li>
<li>
<a href="profile.php" style="text-decoration:none;color:white;">
<i class="fa-solid fa-square-check"></i>
<span>My Profile
</span>
</a>
</li>

<li class="logout">

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

<span>Logout</span>

</a>

</li>
</ul>

</div>

<!-- Main -->

<div class="main">

<!-- Header -->

<div class="header">

<div class="left">

<i class="fa-solid fa-bars menu"></i>

<div>

<h2>
Welcome Back,
<?php echo $_SESSION['username']; ?> 👋
</h2>

<p id="greeting">
Let's find the best scheme for you.
</p>


</div>

</div>

<div class="right">

<div class="search">

<i class="fa-solid fa-magnifying-glass"></i>

<input
type="text"
placeholder="Search Government Schemes...">

</div>

<div class="clockBox">

<i class="fa-regular fa-clock"></i>

<div>

<h3 id="clock">

00:00:00

</h3>

<p id="date">

Loading...

</p>

</div>

</div>

<div class="ipBox">

<i class="fa-solid fa-location-dot"></i>

<div>

<h4>Your IP Address</h4>


<p><?php echo $ip; ?></p>


</div>

</div>

<div class="notify">

<i class="fa-regular fa-bell"></i>

<span>

<?php

echo mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM notifications WHERE user_id='$user_id'"));

?>

</span>
</div>
<button class="dark-mode" onclick="toggleTheme()">
    <i class="fa-solid fa-moon"></i>
</button>
<div class="profile">

<img src="user.png">
<div>

<h4><?php echo $_SESSION['username']; ?></h4>

<p><?php echo $_SESSION['email']; ?></p>

</div>

<i class="fa-solid fa-angle-down"></i>

</div>

</div>

</div>

<!-- पुढचा भाग इथून सुरू होईल -->
<!-- Dashboard Cards -->

<div class="cards">

    <div class="card">
        <div class="card-left">
            <div class="icon blue">
                <i class="fa-solid fa-file-lines"></i>
            </div>

            <div class="card-text">
                <h4>Applied Schemes</h4>
                <h2><?php echo $applied; ?></h2>
                <p>Total Applied</p>
            </div>
        </div>

        <div class="arrow">
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </div>


    <div class="card">
        <div class="card-left">
            <div class="icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="card-text">
                <h4>Approved</h4>
                <h2><?php echo $approved; ?></h2>
                <p>Successfully Approved</p>
            </div>
        </div>

        <div class="arrow">
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </div>


    <div class="card">
        <div class="card-left">
            <div class="icon orange">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>

            <div class="card-text">
                <h4>Pending</h4>
                <h2><?php echo $pending; ?></h2>
                <p>Under Process</p>
            </div>
        </div>

        <div class="arrow">
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </div>


    <div class="card">
        <div class="card-left">
            <div class="icon purple">
                <i class="fa-regular fa-bookmark"></i>
            </div>

            <div class="card-text">
                <h4>Rejected</h4>
                <h2><?php echo $rejected; ?></h2>
                <p>Need Correction</p>
            </div>
        </div>

        <div class="arrow">
            <i class="fa-solid fa-arrow-right"></i>
        </div>
    </div>

</div>

<!-- Graph Section -->
<div class="summary-section">

    <div class="summary-card">

        <div class="summary-left">
            <h3>Welcome Back 👋</h3>
            <p>
                Manage your government scheme applications,
                track status and explore new schemes easily.
            </p>

            <button class="explore-btn"
              onclick="window.location='searchschemes.php'">
              Explore Schemes
              </button>
        </div>

        <div class="summary-right">
<img src="building.jpeg">             
 </div>

    </div>

</div>
<div class="graph-section">

<div class="chart-box">

<h3>Application Overview</h3>

<canvas id="myChart"></canvas>

</div>

<div class="quick-box">

<h3>Quick Actions</h3>

<button onclick="window.location='searchschemes.php'">
<i class="fa-solid fa-magnifying-glass"></i>
Search Scheme
</button>

<button onclick="location.href='eligibility.php'">
Eligibility Check
</button>

<button>
<i class="fa-solid fa-file-circle-plus"></i>
Apply Scheme
</button>

<button>
<i class="fa-solid fa-user"></i>
My Profile
</button>

</div>

</div>

<!-- Next Part -->
<!-- Recent Applications + Notifications -->

<div class="bottom-section">

<div class="recent-box">

<div class="title">

<h3>Recent Applications</h3>

<a href="#">View All</a>

</div>

<table>

<tr>
<th>Scheme</th>
<th>Status</th>
<th>Applied Date</th>
</tr>

<?php

$app=mysqli_query($conn,
"SELECT * FROM applications
WHERE user_id='$user_id'
ORDER BY id DESC
LIMIT 5");

while($row=mysqli_fetch_assoc($app))
{

$status=strtolower($row['status']);

?>

<tr>

<td><?php echo $row['scheme_name']; ?></td>

<td>

<span class="<?php echo $status; ?>">

<?php echo $row['status']; ?>

</span>

</td>

<td><?php echo $row['apply_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>



<div class="profile-card">

<h3>Profile Summary</h3>

<img src="shravaniuser.png">

<h2><?php echo $_SESSION['username']; ?></h2>

<p><?php echo $_SESSION['email']; ?></p>

<hr>

<div class="profile-info">

<p><b>Applied :</b> <?php echo $applied; ?></p>

<p><b>Approved :</b> <?php echo $approved; ?></p>

<p><b>Pending :</b> <?php echo $pending; ?></p>

<p><b>Rejected :</b> <?php echo $rejected; ?></p>

</div>

</div>

</div>
<!-- Footer -->

<footer>

<p>

© 2026 Government Scheme Finder System |
Designed by Team GSFS

</p>

</footer>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="user.js?v=<?php echo time(); ?>"></script>
<script>

window.onload=function(){

    if(localStorage.getItem("theme")=="dark")
    {
        document.body.classList.add("dark");
    }

}

</script>
<script>

function toggleTheme(){

    document.body.classList.toggle("dark");

    if(document.body.classList.contains("dark"))
    {
        localStorage.setItem("theme","dark");
    }
    else
    {
        localStorage.setItem("theme","light");
    }

}

window.onload=function(){

    if(localStorage.getItem("theme")=="dark")
    {
        document.body.classList.add("dark");
    }

}

</script>
</body>

</html>