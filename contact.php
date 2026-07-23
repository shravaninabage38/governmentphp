<?php
session_start();
include("userdb.php");

$scheme = "";

if(isset($_GET['scheme']))
{
    $scheme = $_GET['scheme'];
}

if(isset($_POST['submit']))
{
    if(!isset($_SESSION['user_id']))
    {
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];

    $scheme_name = $scheme;

    $status = "Pending";

    $apply_date = date("Y-m-d");

    mysqli_query($conn,"INSERT INTO applications(user_id,scheme_name,status,apply_date)
    VALUES('$user_id','$scheme_name','$status','$apply_date')");

    echo "<script>
    alert('Application Submitted Successfully');
    window.location='myapplication.php';
    </script>";
}
?>


<html>
<head>
<meta charset="UTF-8">
<title>Apply Now</title>
<link rel="stylesheet" href="contact.css">
</head>

<body>

<div class="header">
    <img src="ashok.jpeg" class="logo" alt="ashok stambh">
<h2>GOVERNMENT SCHEME FINDER SYSTEM</h2>
</div>

<div class="container">

<h1>Apply for <?php echo $scheme; ?></h1>

<form action="#" method="post">

<label>Your Name</label>
<input type="text" name="name" placeholder="Enter your name" required>

<label>Email Address</label>
<input type="email" name="email" placeholder="Enter email address" required>

<label>Mobile Number</label>
<input type="text" name="mobile" placeholder="Enter mobile number" required>

<label>Aadhaar Number</label>
<input type="text" name="aadhaar" placeholder="Enter Aadhaar number" required>

<label>Address</label>
<textarea name="address" rows="5" placeholder="Enter your address" required></textarea>

<br><br>

<button type="submit" name="submit" class="submit-btn">
    Submit
</button>
<a href="javascript:history.back()" class="back-btn">Back</a>

</form>

<?php
if(isset($_POST['name']))
{
echo "<script>alert('Application Submitted Successfully');</script>";
}
?>

</div>

</body>
</html>