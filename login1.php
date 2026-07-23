$_SESSION['username'] = $row['name'];
$_SESSION['user_id'] = $row['id'];
$_SESSION['email'] = $row['email'];

header("Location:userdashboard.php");
exit();