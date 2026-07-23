<?php

$conn=mysqli_connect("localhost","root","","goverment_scheme");

if(!$conn)
{
die("Database Connection Failed");
}

/* Total Users */

$user_query=mysqli_query($conn,"SELECT COUNT(*) AS total FROM user");
$user=mysqli_fetch_assoc($user_query);

/* Total Schemes */

$scheme_query=mysqli_query($conn,"SELECT COUNT(*) AS total FROM schemes");
$scheme=mysqli_fetch_assoc($scheme_query);

/* Total Applications */

$app_query=mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications");
$app=mysqli_fetch_assoc($app_query);

/* Approved Applications */

$approved_query=mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications WHERE status='Approved'");
$approved=mysqli_fetch_assoc($approved_query);

/* Pending Applications */

$pending_query=mysqli_query($conn,"SELECT COUNT(*) AS total FROM applications WHERE status='Pending'");
$pending=mysqli_fetch_assoc($pending_query);

/* Recent Applications */

$recent=mysqli_query($conn,"
SELECT
applications.id,
user.name,
applications.scheme_name,
applications.status,
applications.apply_date
FROM applications
INNER JOIN user
ON applications.user_id=user.id
ORDER BY applications.id DESC
LIMIT 5
");

?>