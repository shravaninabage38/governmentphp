<?php
include("admindb.php");
$msg = "";

if(isset($_GET['msg']))
{
    $msg = $_GET['msg'];
}
$limit = 5; // एका page वर किती records
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM applications WHERE id='$id'");

    header("Location: adminapplications.php?msg=deleted");
    exit();
}
$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];
}

$where = "WHERE 1";

$status = "";

if(isset($_GET['status']))
{
    $status = mysqli_real_escape_string($conn,$_GET['status']);
}

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

if($status != "")
{
    $where .= " AND applications.status='$status'";
}
if($search!="")
{
    $where .= " AND (user.name LIKE '%$search%' OR applications.scheme_name LIKE '%$search%')";
}
/* ACTION */
if(isset($_GET['action']) && isset($_GET['id']))
{
    $id = $_GET['id'];

    if($_GET['action']=="approve")
    {
        mysqli_query($conn,"UPDATE applications SET status='Approved' WHERE id='$id'");
		
		$app = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM applications WHERE id='$id'"));

$user_id = $app['user_id'];

$message = "Your application for ".$app['scheme_name']." has been Approved.";

mysqli_query($conn,
"INSERT INTO notifications(user_id,message,created_at)
VALUES('$user_id','$message',NOW())");
        header("Location: adminapplications.php?msg=approved");
        exit();
    }
    else if($_GET['action']=="reject")
    {
        mysqli_query($conn,"UPDATE applications SET status='Rejected' WHERE id='$id'");
	
		$app = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM applications WHERE id='$id'"));

$user_id = $app['user_id'];

$message = "Your application for ".$app['scheme_name']." has been Rejected.";

mysqli_query($conn,
"INSERT INTO notifications(user_id,message,created_at)
VALUES('$user_id','$message',NOW())");
        header("Location: adminapplications.php?msg=rejected");
        exit();
    }
}

/* DATA */
$result = mysqli_query($conn,
"SELECT applications.*, user.name AS user_name
 FROM applications
 INNER JOIN user ON user.id = applications.user_id
 $where
 ORDER BY applications.id DESC
 LIMIT $start, $limit");
 $totalRecords = mysqli_num_rows(mysqli_query($conn,
"SELECT applications.*
FROM applications
INNER JOIN user ON user.id = applications.user_id
$where"));

$totalPages = ceil($totalRecords / $limit);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Applications</title>

<link rel="stylesheet" href="admin.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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

<li onclick="location.href='manageschemes.php'">
<i class="fa-solid fa-layer-group"></i>
<span>Manage Schemes</span>
</li>

<li onclick="location.href='manageusers.php'">
<i class="fa-solid fa-users"></i>
<span>Manage Users</span>
</li>

<li class="active" onclick="location.href='adminapplications.php'">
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

<div class="main">
<?php
if($msg=="approved")
{
    echo "<div class='success'>Application Approved Successfully!</div>";
}

if($msg=="rejected")
{
    echo "<div class='rejectmsg'>Application Rejected Successfully!</div>";
}

if($msg=="deleted")
{
    echo "<div class='deletemsg'>Application Deleted Successfully!</div>";
}
?>
<div class="topbar">

<div>

<h2>Applications</h2>

<p>Manage all Scheme Applications</p>

</div>

<div class="search">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search User or Scheme"
value="<?php echo $search; ?>">

<button type="submit">

<i class="fa-solid fa-magnifying-glass"></i>

</button>

</form>

</div>

</div>
<div class="cards">

<div class="card blue">
<h2><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM applications")); ?></h2>
<p>Total</p>
</div>

<div class="card green">
<h2><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM applications WHERE status='Pending'")); ?></h2>
<p>Pending</p>
</div>

<div class="card orange">
<h2><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM applications WHERE status='Approved'")); ?></h2>
<p>Approved</p>
</div>

<div class="card red">
<h2><?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM applications WHERE status='Rejected'")); ?></h2>
<p>Rejected</p>
</div>

</div>
<div class="filters">
<a href="adminapplications.php">All</a>
<a href="adminapplications.php?status=Pending"
class="<?php if($status=="Pending") echo 'active'; ?>">
Pending
</a>
<a href="adminapplications.php?status=Approved"
class="<?php if($status=="Approved") echo 'active'; ?>">
Approved
</a>
<a href="adminapplications.php?status=Rejected"
class="<?php if($status=="Rejected") echo 'active'; ?>">
Rejected
</a>
</div>
<div class="top-buttons">

<a class="pdf-btn" href="export_pdf.php">
    Export PDF
</a>

<a class="excel-btn" href="export_applications.php">
    Export Excel
</a>

</div>
<div class="table-box">

<table>
<tr>
<th>SR.No</th>
<th>User</th>
<th>Scheme</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
<?php
$sr = $start + 1;
?>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $sr++; ?></td>
<td><?php echo $row['user_name']; ?></td>
<td><?php echo $row['scheme_name']; ?></td>

<td>
<?php
if($row['status']=="Pending")
{
    echo "<span class='pending'>Pending</span>";
}
else if($row['status']=="Approved")
{
    echo "<span class='approved'>Approved</span>";
}
else
{
    echo "<span class='rejected'>Rejected</span>";
}
?>
</td>
<td><?php echo $row['apply_date']; ?></td>

<td>

<?php
if($row['status']=="Pending")
{
?>

<a class="approve-btn"
href="adminapplications.php?action=approve&id=<?php echo $row['id']; ?>">
Approve
</a>

<a class="reject-btn"
href="adminapplications.php?action=reject&id=<?php echo $row['id']; ?>">
Reject
</a>

<br><br>

<?php
}
?>

<a class="view-btn"
href="javascript:void(0)"
onclick="openModal(
'<?php echo $row['user_name']; ?>',
'<?php echo $row['scheme_name']; ?>',
'<?php echo $row['status']; ?>',
'<?php echo $row['apply_date']; ?>'
)">
View
</a>

<a class="delete-btn"
href="adminapplications.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this application?')">
Delete
</a>

</td>
</tr>

<?php } ?>

</table>
<script>
function openModal(user, scheme, status, date)
{
    document.getElementById("m_user").innerText = user;
    document.getElementById("m_scheme").innerText = scheme;
    document.getElementById("m_status").innerText = status;
    document.getElementById("m_date").innerText = date;

    document.getElementById("myModal").style.display = "block";
}

function closeModal()
{
    document.getElementById("myModal").style.display = "none";
}
</script>
<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++) { ?>
<a href="adminapplications.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>&status=<?php echo $status; ?>"
class="<?php echo ($page==$i)?'active':''; ?>">
<?php echo $i; ?>
</a>
<?php } ?>
</div>
<div id="myModal" class="modal">

  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>

    <h2>Application Details</h2>

    <p><b>User:</b> <span id="m_user"></span></p>
    <p><b>Scheme:</b> <span id="m_scheme"></span></p>
    <p><b>Status:</b> <span id="m_status"></span></p>
    <p><b>Date:</b> <span id="m_date"></span></p>

  </div>

</div>

</body>

</html>