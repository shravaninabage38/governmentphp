<?php

session_start();

include("userdb.php");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Government Scheme Finder System</title>

<link rel="stylesheet" href="style.css">


<style>


.scheme-list{

display:grid;
grid-template-columns:repeat(3,1fr);
gap:25px;
margin-top:25px;

}


.scheme-card{

background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.15);
border-top:5px solid #0d47a1;

}


.scheme-card h3{

color:#0d47a1;
margin-bottom:15px;

}


.scheme-card p{

margin:10px 0;
color:#444;

}


.view-btn,
.save-btn{

display:inline-block;
padding:10px 15px;
border-radius:7px;
color:white;
text-decoration:none;
margin-top:15px;
margin-right:5px;

}


.view-btn{

background:#1565c0;

}


.save-btn{

background:#2e7d32;

}


.view-btn:hover{

background:#0d47a1;

}


.save-btn:hover{

background:#1b5e20;

}


@media(max-width:900px){

.scheme-list{

grid-template-columns:1fr 1fr;

}

}


@media(max-width:600px){

.scheme-list{

grid-template-columns:1fr;

}

}


</style>



<script>


function openEligibility()
{
    window.location.href="eligibility.php";
}



function changeLanguage()

{

var lang=document.getElementById("language").value;


if(lang=="en")

{

document.getElementById("title").innerHTML="Search Government Schemes";

document.getElementById("catlabel").innerHTML="Select Category";

document.getElementById("statelabel").innerHTML="Select State";

document.getElementById("deptlabel").innerHTML="Select Department";

document.getElementById("langlabel").innerHTML="Select Language";

document.getElementById("popular").innerHTML="Popular Categories";

}



else if(lang=="hi")

{

document.getElementById("title").innerHTML="सरकारी योजनाएँ खोजें";

document.getElementById("catlabel").innerHTML="श्रेणी चुनें";

document.getElementById("statelabel").innerHTML="राज्य चुनें";

document.getElementById("deptlabel").innerHTML="विभाग चुनें";

document.getElementById("langlabel").innerHTML="भाषा चुनें";

document.getElementById("popular").innerHTML="लोकप्रिय श्रेणियाँ";

}



else if(lang=="mr")

{

document.getElementById("title").innerHTML="शासकीय योजना शोधा";

document.getElementById("catlabel").innerHTML="श्रेणी निवडा";

document.getElementById("statelabel").innerHTML="राज्य निवडा";

document.getElementById("deptlabel").innerHTML="विभाग निवडा";

document.getElementById("langlabel").innerHTML="भाषा निवडा";

document.getElementById("popular").innerHTML="लोकप्रिय विभाग";

}

}



</script>


</head>



<body>


<div class="header">

<img src="ashok.jpeg">

<h2>

GOVERNMENT SCHEME FINDER SYSTEM

</h2>

</div>




<div class="container">



<h1 id="title">

Search Government Schemes

</h1>




<form action="eligibility.php" method="GET">



<div class="search-box">


<input

type="text"

name="scheme"

placeholder="Enter Scheme Name or Keyword..."

required>


<button type="submit">

Search

</button>


</div>




<div class="row">



<div class="box">


<label id="catlabel">

Select Category

</label>


<select name="category" onchange="openEligibility()">


<option>Select Category</option>


<?php


$query=mysqli_query($conn,

"SELECT DISTINCT category FROM schemes");


while($cat=mysqli_fetch_assoc($query))

{


?>

<option>

<?php echo $cat['category']; ?>

</option>


<?php

}

?>


</select>


</div>





<div class="box">


<label id="statelabel">

Select State

</label>


<select name="state">


<option>Select State</option>

<option>Maharashtra</option>

<option>Gujarat</option>

<option>Karnataka</option>

<option>Goa</option>

<option>Delhi</option>

<option>Rajasthan</option>

<option>Uttar Pradesh</option>


</select>


</div>





<div class="box">


<label id="deptlabel">

Select Department

</label>


<select name="department">


<option>Select Department</option>


<?php


$query=mysqli_query($conn,

"SELECT DISTINCT department FROM schemes");


while($dept=mysqli_fetch_assoc($query))

{


?>

<option>

<?php echo $dept['department']; ?>

</option>


<?php

}

?>


</select>


</div>





<div class="box">


<label id="langlabel">

Select Language

</label>


<select id="language" onchange="changeLanguage()">



<option value="en">

English

</option>


<option value="hi">

Hindi

</option>


<option value="mr">

Marathi

</option>



</select>


</div>



</div>



</form>





<h2 id="popular" class="title">

Popular Categories

</h2>




<div class="categories">



<?php


$query=mysqli_query($conn,

"SELECT DISTINCT category FROM schemes");


while($row=mysqli_fetch_assoc($query))

{


?>


<div class="cat">


<a href="eligibility.php?scheme=<?php echo urlencode($row['category']); ?>">

<?php echo $row['category']; ?>

</a>


</div>


<?php

}

?>


</div>





<h2 class="title">

Available Government Schemes

</h2>




<div class="scheme-list">



<?php


$scheme_query=mysqli_query($conn,

"SELECT * FROM schemes");



while($scheme=mysqli_fetch_assoc($scheme_query))

{


?>


<div class="scheme-card">


<h3>

<?php echo $scheme['scheme_name']; ?>

</h3>



<p>

<b>Category:</b>

<?php echo $scheme['category']; ?>

</p>



<p>

<b>Eligibility:</b>

<?php echo $scheme['eligibility']; ?>

</p>



<p>

<b>Benefits:</b>

<?php echo $scheme['benefits']; ?>

</p>




<a href="eligibility.php?scheme=<?php echo urlencode($scheme['scheme_name']); ?>" 
class="view-btn">

View Details

</a>




<a href="savescheme.php?id=<?php echo $scheme['id']; ?>" 
class="save-btn">
⭐ Save Scheme
</a>



</div>



<?php

}

?>



</div>





<br><br>


<div class="footer">


<p>

© 2026 Government Scheme Finder System

</p>


</div>



</div>



</body>

</html>