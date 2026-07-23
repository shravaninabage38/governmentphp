<?php

$occupation = $_POST['occupation'];
$income = $_POST['income'];
$category = $_POST['category'];
$state = $_POST['state'];
$age = $_POST['age'];
$disability = $_POST['disability'];

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Eligibility Result</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">
    <img src="ashok.jpeg" class="logo" alt="Ashok Stambh">
    <h2>GOVERNMENT SCHEME FINDER SYSTEM</h2>
</div>

<div class="container">

<h1>You are Eligible for the Following Schemes</h1>

<?php

/* Student */

if($occupation=="Student")
{
?>

<div class="scheme-box">
    <span>✅ Post Matric Scholarship Scheme</span>
    <a href="details.php?scheme=Post Matric Scholarship Scheme" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ National Scholarship Scheme</span>
    <a href="details.php?scheme=National Scholarship Scheme" class="view-btn">View Details</a>
</div>

<?php
}

/* Farmer */

if($occupation=="Farmer")
{
?>

<div class="scheme-box">
    <span>✅ PM Kisan Yojana</span>
    <a href="details.php?scheme=PM Kisan Yojana" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ Kisan Credit Card (KCC)</span>
    <a href="details.php?scheme=Kisan Credit Card (KCC)" class="view-btn">View Details</a>
</div>

<?php
}

/* Business */

if($occupation=="Business")
{
?>

<div class="scheme-box">
    <span>✅ PM Mudra Loan Yojana</span>
    <a href="details.php?scheme=PM Mudra Loan Yojana" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ PM SVANidhi Yojana</span>
    <a href="details.php?scheme=PM SVANidhi Yojana" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ Stand-Up India Scheme</span>
    <a href="details.php?scheme=Stand-Up India Scheme" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ Startup India Scheme</span>
    <a href="details.php?scheme=Startup India Scheme" class="view-btn">View Details</a>
</div>

<?php
}

/* Employee */

if($occupation=="Employee")
{
?>

<div class="scheme-box">
    <span>✅ Atal Pension Yojana</span>
    <a href="details.php?scheme=Atal Pension Yojana" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ Sukanya Samriddhi Yojana</span>
    <a href="details.php?scheme=Sukanya Samriddhi Yojana" class="view-btn">View Details</a>
</div>

<?php
}
/* Unemployed */

if($occupation=="Unemployed")
{
?>

<div class="scheme-box">
    <span>✅ E-Shram Card Yojana</span>
    <a href="details.php?scheme=E-Shram Card Yojana" class="view-btn">View Details</a>
</div>

<?php
}

/* Low Income Schemes */

if($income<=300000)
{
?>

<div class="scheme-box">
    <span>✅ Ayushman Bharat Yojana</span>
    <a href="details.php?scheme=Ayushman Bharat Yojana" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ PM Awas Yojana</span>
    <a href="details.php?scheme=PM Awas Yojana" class="view-btn">View Details</a>
</div>

<div class="scheme-box">
    <span>✅ Mahatma Jyotiba Phule Jan Arogya Yojana (MJPJAY)</span>
    <a href="details.php?scheme=Mahatma Jyotiba Phule Jan Arogya Yojana (MJPJAY)" class="view-btn">View Details</a>
</div>

<?php
}

/* Very Low Income */

if($income<=200000)
{
?>

<div class="scheme-box">
    <span>✅ PM Ujjwala Yojana</span>
    <a href="details.php?scheme=PM Ujjwala Yojana" class="view-btn">View Details</a>
</div>

<?php
}

/* No Scheme Found */

if(
    $occupation!="Student" &&
    $occupation!="Farmer" &&
    $occupation!="Business" &&
    $occupation!="Employee" &&
    $occupation!="Unemployed" &&
    $income>300000
)
{
?>

<div class="scheme-box">
    <span style="color:red;font-weight:bold;">
        ❌ No Scheme Found
    </span>
</div>

<?php
}
?>

</div>

</body>
</html>