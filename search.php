<html>
<head>
<meta charset="UTF-8">
<title>Government Scheme Finder System</title>

<link rel="stylesheet" href="style.css">

<script>

function searchScheme()
{
    var text=document.getElementById("scheme").value.trim();

    if(text=="")
    {
        alert("Please enter Scheme Name");
        return false;
    }

    window.location.href="eligibility.html";
    return false;
}

function openEligibility()
{
    window.location.href="eligibility.html";
}

</script>

</head>

<body>

<!-- Header -->

<div class="header">

<img src="ashok.jpeg">

<h2>GOVERNMENT SCHEME FINDER SYSTEM</h2>

</div>

<!-- Container -->

<div class="container">

<h1>Search Government Schemes</h1>

<!-- Search Box -->

<form onsubmit="return searchScheme();">

<div class="search-box">

<input
type="text"
id="scheme"
placeholder="Enter Scheme Name or Keyword...">

<button type="submit">
Search
</button>

</div>

</form>

<!-- Filter Row -->

<div class="row">

<div class="box">

<label>Select Category</label>

<select onchange="openEligibility()">

<option>Select Category</option>

<option>Agriculture</option>

<option>Education</option>

<option>Health</option>

<option>Employment</option>

<option>Women & Child</option>

<option>Rural Development</option>

<option>Social Justice</option>

<option>Housing</option>

</select>

</div>

<div class="box">

<label>Select State</label>

<select>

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

<label>Select Department</label>

<select onchange="openEligibility()">

<option>Select Department</option>

<option>Agriculture</option>

<option>Education</option>

<option>Health</option>

<option>Women & Child</option>

<option>Social Welfare</option>

</select>

</div>

<div class="box">

<label>Select Language</label>

<select id="language">

<option>English</option>

<option>Marathi</option>

<option>Hindi</option>

</select>

</div>

</div>

<h2 class="title">Popular Categories</h2>

<div class="categories">
<div class="cat" onclick="openEligibility()">
Agriculture
</div>

<div class="cat" onclick="openEligibility()">
Education
</div>

<div class="cat" onclick="openEligibility()">
Health
</div>

<div class="cat" onclick="openEligibility()">
Employment
</div>

<div class="cat" onclick="openEligibility()">
Women & Child
</div>

<div class="cat" onclick="openEligibility()">
Rural Development
</div>

<div class="cat" onclick="openEligibility()">
Social Justice
</div>

<div class="cat" onclick="openEligibility()">
Housing
</div>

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