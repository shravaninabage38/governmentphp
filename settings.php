<?php
include("admindb.php");
$msg="";

if(isset($_POST['save']))
{
    $fullname=$_POST['fullname'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    mysqli_query($conn,"UPDATE admins SET
    fullname='$fullname',
    email='$email',
    password='$password'
    WHERE id=1");

    $msg="Settings Updated Successfully";
}

$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM admins WHERE id=1"));

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Settings</title>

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

<li onclick="location.href='notifications.php'">
<i class="fa-regular fa-bell"></i>
<span>Notifications</span>
</li>

<li class="active">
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
<p>Welcome,
<b><?php echo $data['fullname']; ?></b>
</p>
<div>
<h2>Settings</h2>
<p>Manage Admin Settings</p>
</div>
</div>

<div class="settings-box">

<form method="POST">

<label><b>Admin Name</b></label>

<input type="text" name="fullname"
value="<?php echo $data['fullname']; ?>">

<label><b>Email</b></label>

<input type="email" name="email"
value="<?php echo $data['email']; ?>">

<label><b>New Password</b></label>

<input type="password"
id="password"
name="password"
value="<?php echo $data['password']; ?>">

<div style="display:flex;align-items:center;gap:8px;margin:15px 0;">
    <input
        type="checkbox"
        id="showpass"
        onclick="togglePassword()"
        style="width:18px;height:18px;margin:0;padding:0;">
    <label for="showpass" style="margin:0;">Show Password</label>
</div>

<label><b>Email Notifications</b></label>

<select>
<option>Enable</option>
<option>Disable</option>
</select>

<?php
if($msg!="")
{
?>
<div class="success">
<?php echo $msg; ?>
</div>
<?php
}
?>
<button class="savebtn" type="submit" name="save">
<i class="fa-solid fa-floppy-disk"></i>
Save Settings
</button>

</form>

</div>

</div>

</div>
<script>
function togglePassword()
{
    var x=document.getElementById("password");

    if(x.type=="password")
    {
        x.type="text";
    }
    else
    {
        x.type="password";
    }
}
</script>
<script>

setTimeout(function(){

var msg=document.querySelector(".success");

if(msg)
{
msg.style.display="none";
}

},3000);

</script>
</body>
</html>