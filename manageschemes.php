<?php
include("admindb.php");

/* Search */
$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

/* Cards */

$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM schemes"));

$active = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM schemes
WHERE status='Active'"));

$inactive = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM schemes
WHERE status='Inactive'"));

/* Delete Scheme */

if(isset($_GET['delete']))
{
    $id = (int)$_GET['delete'];

    mysqli_query($conn,"
    DELETE FROM schemes
    WHERE id='$id'");

    header("Location: manageschemes.php");
    exit();
}

/* Add Scheme */

if(isset($_POST['addscheme']))
{
    $schemename = mysqli_real_escape_string($conn,$_POST['schemename']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $eligibility = mysqli_real_escape_string($conn,$_POST['eligibility']);
    $benefits = mysqli_real_escape_string($conn,$_POST['benefits']);
    $lastdate = $_POST['lastdate'];
    $status = $_POST['status'];

    mysqli_query($conn,"
    INSERT INTO schemes
    (
        scheme_name,
        category,
        description,
        eligibility,
        benefits,
        last_date,
        status
    )
    VALUES
    (
        '$schemename',
        '$category',
        '$description',
        '$eligibility',
        '$benefits',
        '$lastdate',
        '$status'
    )");

    header("Location: manageschemes.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Schemes</title>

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

<li class="active" onclick="location.href='manageschemes.php'">
<i class="fa-solid fa-layer-group"></i>
<span>Manage Schemes</span>
</li>

<li onclick="location.href='manageusers.php'">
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

<div class="left">

<i class="fa-solid fa-bars menu"></i>

<div>

<h2>Manage Schemes</h2>

<p>Add, Edit and Delete Government Schemes</p>

</div>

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

<!-- Cards -->

<div class="cards">

<div class="card blue">

<div class="icon">

<i class="fa-solid fa-layer-group"></i>

</div>

<div class="details">

<h2><?php echo $total['total']; ?></h2>

<p>Total Schemes</p>

</div>

</div>

<div class="card green">

<div class="icon">

<i class="fa-solid fa-circle-check"></i>

</div>

<div class="details">

<h2><?php echo $active['total']; ?></h2>

<p>Active Schemes</p>

</div>

</div>

<div class="card red">

<div class="icon">

<i class="fa-solid fa-circle-xmark"></i>

</div>

<div class="details">

<h2><?php echo $inactive['total']; ?></h2>

<p>Inactive Schemes</p>

</div>

</div>

<div class="card orange">

<div class="icon">

<i class="fa-solid fa-database"></i>

</div>

<div class="details">

<h2><?php echo $total['total']; ?></h2>

<p>Total Records</p>

</div>

</div>

</div>

<!-- Page Header -->

<div class="page-header">

    <h2>Manage Schemes</h2>

    <div class="header-right">

        <form method="GET" class="search-form">

<input
type="text"
name="search"
class="scheme-search"
placeholder="Search Scheme..."
value="<?php echo $search; ?>">

<button type="submit" class="searchbtn">
<i class="fa-solid fa-magnifying-glass"></i>
Search
</button>

</form>

        <button
            type="button"
            class="addbtn"
            onclick="document.getElementById('popup').style.display='flex'">

            <i class="fa-solid fa-plus"></i>
            Add Scheme

        </button>

    </div>

</div>
<!-- Add Scheme Popup -->

<div class="popup" id="popup">

<div class="popup-content">

<div class="popup-header">

<h2>Add New Scheme</h2>

<i class="fa-solid fa-xmark"
onclick="document.getElementById('popup').style.display='none'"></i>

</div>

<form method="POST">

<input
type="text"
name="schemename"
placeholder="Scheme Name"
required>

<input
type="text"
name="category"
placeholder="Category"
required>

<textarea
name="description"
rows="4"
placeholder="Description"
required></textarea>

<textarea
name="eligibility"
rows="4"
placeholder="Eligibility"
required></textarea>

<textarea
name="benefits"
rows="4"
placeholder="Benefits"
required></textarea>

<input
type="date"
name="lastdate"
required>

<select name="status">

<option value="Active">Active</option>

<option value="Inactive">Inactive</option>

</select>

<input
type="submit"
name="addscheme"
value="Add Scheme"
class="savebtn">

</form>

</div>

</div>

<!-- Table Start -->

<div class="table-box">

<table>

<tr>

<th>ID</th>

<th>Scheme Name</th>

<th>Category</th>

<th>Status</th>

<th>Last Date</th>

<th>Action</th>

</tr>
<?php

if($search!="")
{
$data=mysqli_query($conn,"
SELECT * FROM schemes
WHERE scheme_name LIKE '%$search%'
OR category LIKE '%$search%'
ORDER BY id DESC");
}
else
{
$data=mysqli_query($conn,"
SELECT * FROM schemes
ORDER BY id DESC");
}

if(mysqli_num_rows($data)==0)
{
echo "
<tr>
<td colspan='6' style='text-align:center;padding:25px;color:gray;font-size:17px;'>
No Schemes Found
</td>
</tr>";
}

while($row=mysqli_fetch_assoc($data))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['scheme_name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<?php

if($row['status']=="Active")
{
echo "<span class='status active'>Active</span>";
}
else
{
echo "<span class='status inactive'>Inactive</span>";
}

?>

</td>

<td>

<?php

if($row['last_date']=="")
{
echo "N/A";
}
else
{
echo date("d M Y",strtotime($row['last_date']));
}

?>

</td>

<td>

<a href="editscheme.php?id=<?php echo $row['id']; ?>" class="editbtn">

<i class="fa-solid fa-pen-to-square"></i>

</a>

<a
href="manageschemes.php?delete=<?php echo $row['id']; ?>"
class="deletebtn"
onclick="return confirm('Are you sure you want to delete this scheme?')">

<i class="fa-solid fa-trash"></i>

</a>

</td>

</tr>

<?php

}

?>
</table>

</div>

</div>

</div>

<script src="admin.js"></script>

<script>

// Close popup when clicking outside

window.onclick = function(event)
{
    var popup = document.getElementById("popup");

    if(event.target == popup)
    {
        popup.style.display = "none";
    }
}

</script>

</body>

</html>