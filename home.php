<?php
include("language.php");
include("userdb.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Government Scheme Finder System</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#eef2f7;
}

.main-border{
width:100%;
min-height:100vh;
background:#fff;
border:3px solid #003366;
}

.header{
background:#003366;
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
color:#fff;
}

.logo-area{
    display:flex;
    align-items:center;
    gap:20px;
}

.logo-area img{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
}

.logo{
    font-size:28px;
    font-weight:bold;
}
.nav{
display:flex;
gap:25px;
}

.nav a{
color:white;
text-decoration:none;
font-weight:bold;
}

.nav a:hover{
color:#ffd700;
}

.hero{
display:flex;
justify-content:space-between;
align-items:center;
padding:60px;
}

.hero-text{
width:55%;
}

.hero-text h1{
font-size:45px;
margin-bottom:20px;
}

.hero-text p{
font-size:20px;
margin-bottom:25px;
color:#555;
}

.hero-image{
width:40%;
text-align:center;
}

.hero-image img{
width:100%;
max-width:420px;
}

.btn{
padding:14px 35px;
border:none;
border-radius:5px;
font-size:18px;
cursor:pointer;
color:white;
}

.login{
background:#0d6efd;
}

.register{
background:#198754;
margin-left:10px;
}

.search-section{
padding:20px 60px;
}

.search-form{
display:flex;
gap:15px;
}

.search-form input{
flex:1;
padding:15px;
font-size:18px;
border:1px solid #ccc;
border-radius:5px;
}

.search-form button{
padding:15px 30px;
background:#0d6efd;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
}

.scheme-section{
padding:20px 60px 60px;
}

.scheme-section h2{
font-size:32px;
color:#003366;
margin-bottom:25px;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:20px;
}

.card{
background:white;
border-radius:10px;
padding:25px;
box-shadow:0 5px 15px rgba(0,0,0,.15);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card i{
font-size:50px;
color:#0d6efd;
margin-bottom:15px;
}

.card h3{
margin-bottom:10px;
color:#003366;
}

.card p{
margin:8px 0;
line-height:24px;
}

.viewbtn{
display:inline-block;
margin-top:15px;
padding:10px 18px;
background:#0d6efd;
color:white;
text-decoration:none;
border-radius:5px;
}

.applybtn{
display:inline-block;
margin-top:15px;
margin-left:8px;
padding:10px 18px;
background:#198754;
color:white;
text-decoration:none;
border-radius:5px;
}

footer{
background:#003366;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}
.language{
    margin-left:20px;
}

.language select{
    padding:8px 12px;
    border-radius:5px;
    border:none;
    font-size:15px;
    cursor:pointer;
    background:white;
    color:#003366;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="main-border">

<div class="header">

<div class="logo-area">

        <img src="ashok.png" class="logo">


<div class="logo">
GOVERNMENT SCHEME FINDER SYSTEM
</div>

</div>

<div class="nav">
    <a href="home.php"><?php echo $lang['home']; ?></a>
    <a href="about.php"><?php echo $lang['about']; ?></a>
    <a href="scheme.php"><?php echo $lang['scheme']; ?></a>
    <a href="contact.php"><?php echo $lang['contact']; ?></a>
</div>
<div class="language">

<form method="GET">

<select name="lang" onchange="this.form.submit()">

<option value="english"
<?php if($_SESSION['lang']=="english") echo "selected"; ?>>
English
</option>

<option value="marathi"
<?php if($_SESSION['lang']=="marathi") echo "selected"; ?>>
मराठी
</option>

<option value="hindi"
<?php if($_SESSION['lang']=="hindi") echo "selected"; ?>>
हिंदी
</option>

</select>

</form>

</div>
</div>

<div class="hero">

<div class="hero-text">

<h1><?php echo $lang['find']; ?></h1>

<p><?php echo $lang['description']; ?></p>


<button class="btn login" onclick="location.href='login.php?lang=<?php echo $_SESSION['lang']; ?>'">
<?php echo $lang['login']; ?>
</button>


<button class="btn register"
onclick="location.href='register.php?lang=<?php echo $_SESSION['lang']; ?>'">
<?php echo $lang['register']; ?>
</button>
</div>

<div class="hero-image">
<img src="building.jpeg">
</div>

</div>

<div class="search-section">

<form method="GET" class="search-form">

<input
type="text"
name="search"
placeholder="<?php echo $lang['search_placeholder']; ?>"
value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">

<button type="submit">
<i class="fa fa-search"></i>
Search
</button>

</form>

</div>

<div class="scheme-section">

<h2>Government Schemes</h2>

<div class="cards">
<?php

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql = "SELECT * FROM schemes
            WHERE status='Active'
            AND (
                scheme_name LIKE '%$search%'
                OR category LIKE '%$search%'
                OR description LIKE '%$search%'
            )
            ORDER BY id DESC";
}
else
{
    $sql = "SELECT * FROM schemes
            WHERE status='Active'
            ORDER BY id DESC";
}

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<div class="card">

<i class="fa-solid fa-file-lines"></i>

<h3><?php echo $row['scheme_name']; ?></h3>

<p><b>Category :</b> <?php echo $row['category']; ?></p>

<p><?php echo substr($row['description'],0,120); ?>...</p>

<p>
<b>Last Date :</b>
<?php echo date("d M Y",strtotime($row['last_date'])); ?>
</p>

<a href="schemedeatils.php?id=<?php echo $row['id']; ?>" class="viewbtn">
View Details
</a>

<a href="login.php" class="applybtn">
Apply Now
</a>

</div>


<?php
    }
}
else
{
?>

<div style="grid-column:1/-1;text-align:center;padding:40px;">

<h2>No Government Schemes Available</h2>

<p>Admin has not added any schemes yet.</p>

</div>

<?php
}
?>

</div>

</div>

<footer>

<p>
© 2026 Government Scheme Finder System | All Rights Reserved
</p>

</footer>

</div>

</body>
</html>