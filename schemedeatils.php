<?php

include("userdb.php");

$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';

if(!isset($_GET['id']))
{
    header("Location:index.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM schemes WHERE id='$id'");

if(mysqli_num_rows($result)==0)
{
    echo "Scheme Not Found";
    exit();
}

$row = mysqli_fetch_assoc($result);


if($lang=="mr")
{
    $scheme_name = "scheme_name_mr";
    $category = "category_mr";
    $description = "description_mr";
    $eligibility = "eligibility_mr";
    $benefits = "benefits_mr";
}
elseif($lang=="hi")
{
    $scheme_name = "scheme_name_hi";
    $category = "category_hi";
    $description = "description_hi";
    $eligibility = "eligibility_hi";
    $benefits = "benefits_hi";
}
else
{
    $scheme_name = "scheme_name";
    $category = "category";
    $description = "description";
    $eligibility = "eligibility";
    $benefits = "benefits";
}

?>


<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>
<?php echo $row[$scheme_name]; ?>
</title>


<style>

body{
font-family:Arial;
background:#eef2f7;
margin:0;
}

.container{
width:80%;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.2);
}

h1{
color:#003366;
}

h3{
margin-top:25px;
color:#0d6efd;
}

p{
font-size:18px;
line-height:28px;
}

.btn{
display:inline-block;
padding:12px 25px;
margin-top:25px;
background:#198754;
color:white;
text-decoration:none;
border-radius:5px;
}

.back{
background:#0d6efd;
margin-left:10px;
}

</style>

</head>


<body>


<div class="container">


<h1>
<?php echo $row[$scheme_name]; ?>
</h1>


<h3>
<?php
if($lang=="mr")
{
echo "योजनेची श्रेणी";
}
elseif($lang=="hi")
{
echo "योजना श्रेणी";
}
else
{
echo "Scheme Category";
}
?>
</h3>

<p>
<?php echo $row[$category]; ?>
</p>



<h3>
<?php
if($lang=="mr")
{
echo "या योजनेबद्दल";
}
elseif($lang=="hi")
{
echo "इस योजना के बारे में";
}
else
{
echo "About this Scheme";
}
?>
</h3>


<p>
<?php echo $row[$description]; ?>
</p>




<h3>
<?php
if($lang=="mr")
{
echo "योजनेचा उद्देश";
}
elseif($lang=="hi")
{
echo "योजना का उद्देश्य";
}
else
{
echo "Objective of the Scheme";
}
?>
</h3>


<p>

<?php

if($lang=="mr")
{
echo "या सरकारी योजनेचा उद्देश पात्र नागरिकांना आर्थिक मदत, शैक्षणिक सुविधा, आरोग्य सेवा, रोजगाराच्या संधी आणि विविध कल्याणकारी सेवा उपलब्ध करून देणे आहे.";
}

elseif($lang=="hi")
{
echo "इस सरकारी योजना का उद्देश्य पात्र नागरिकों को आर्थिक सहायता, शिक्षा, स्वास्थ्य सेवाएं, रोजगार के अवसर और विभिन्न कल्याणकारी सेवाएं प्रदान करना है।";
}

else
{
echo "This government scheme has been introduced to improve the quality of life of eligible citizens by providing financial assistance, educational support, healthcare benefits, employment opportunities and various welfare services.";
}

?>

</p>




<h3>
<?php
if($lang=="mr")
{
echo "पात्रता निकष";
}
elseif($lang=="hi")
{
echo "पात्रता मानदंड";
}
else
{
echo "Eligibility Criteria";
}
?>
</h3>


<p>
<?php echo $row[$eligibility]; ?>
</p>




<h3>
<?php
if($lang=="mr")
{
echo "फायदे";
}
elseif($lang=="hi")
{
echo "लाभ";
}
else
{
echo "Benefits";
}
?>
</h3>


<p>
<?php echo $row[$benefits]; ?>
</p>




<h3>
<?php
if($lang=="mr")
{
echo "आवश्यक कागदपत्रे";
}
elseif($lang=="hi")
{
echo "आवश्यक दस्तावेज";
}
else
{
echo "Required Documents";
}
?>
</h3>


<ul style="font-size:18px;line-height:35px;margin-left:25px;">

<li>Aadhaar Card</li>
<li>Identity Proof</li>
<li>Address Proof</li>
<li>Income Certificate</li>
<li>Caste Certificate</li>
<li>Bank Passbook Copy</li>
<li>Passport Size Photograph</li>
<li>Mobile Number</li>

</ul>




<h3>
<?php
if($lang=="mr")
{
echo "अर्ज प्रक्रिया";
}
elseif($lang=="hi")
{
echo "आवेदन प्रक्रिया";
}
else
{
echo "Application Process";
}
?>
</h3>


<p>

<?php

if($lang=="mr")
{
echo "अर्जदारांनी नोंदणी प्रक्रिया पूर्ण करून पात्रता तपासावी, आवश्यक कागदपत्रे अपलोड करून अर्ज सादर करावा.";
}

elseif($lang=="hi")
{
echo "आवेदकों को पंजीकरण प्रक्रिया पूरी करके पात्रता जांचनी चाहिए और आवश्यक दस्तावेज अपलोड करके आवेदन जमा करना चाहिए।";
}

else
{
echo "Eligible applicants should complete registration, verify eligibility, upload required documents and submit the application.";
}

?>

</p>




<h3>
<?php
if($lang=="mr")
{
echo "शेवटची तारीख";
}
elseif($lang=="hi")
{
echo "अंतिम तिथि";
}
else
{
echo "Last Date";
}
?>
</h3>


<p>
<b>
<?php echo date("d M Y",strtotime($row['last_date'])); ?>
</b>
</p>



<a href="login.php" class="btn">

<?php

if($lang=="mr")
{
echo "आता अर्ज करा";
}

elseif($lang=="hi")
{
echo "अभी आवेदन करें";
}

else
{
echo "Apply Now";
}

?>

</a>



<a href="home.php" class="btn back">

<?php

if($lang=="mr")
{
echo "मागे जा";
}

elseif($lang=="hi")
{
echo "वापस जाएं";
}

else
{
echo "Back";
}

?>

</a>



</div>


</body>
</html>