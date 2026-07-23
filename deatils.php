<?php

$scheme="";

if(isset($_GET['scheme']))
{
    $scheme=$_GET['scheme'];
}

$title="";
$image="";
$description="";
$eligibility=array();
$benefits=array();
$documents=array();

if($scheme=="PM Kisan Yojana")
{
    $title="PM Kisan Yojana";
    $image="pmkisan.jpg";

    $description="PM Kisan Yojana provides financial assistance of Rs.6000 per year to eligible farmer families.";

    $eligibility=array(
        "Indian Farmer",
        "Land Holder",
        "Valid Aadhaar Card"
    );

    $benefits=array(
        "Rs.6000 Per Year",
        "Direct Bank Transfer",
        "Government Support"
    );

    $documents=array(
        "Aadhaar Card",
        "Bank Passbook",
        "Land Record",
        "Passport Size Photo"
    );
}

elseif($scheme=="Ayushman Bharat Yojana")
{
    $title="Ayushman Bharat Yojana";
    $image="ayushman.jpg";

    $description="Ayushman Bharat Yojana provides free health insurance up to Rs.5 lakh per family.";

    $eligibility=array(
        "Indian Citizen",
        "Eligible Family",
        "Valid Aadhaar Card"
    );

    $benefits=array(
        "Rs.5 Lakh Health Cover",
        "Cashless Treatment",
        "Free Hospitalization"
    );

    $documents=array(
        "Aadhaar Card",
        "Ration Card",
        "Income Certificate",
        "Mobile Number"
    );
}

elseif($scheme=="E-Shram Card Yojana")
{
    $title="E-Shram Card Yojana";
    $image="e-shram.jpg";

    $description="E-Shram Card Yojana provides social security benefits to unorganized workers.";

    $eligibility=array(
        "Unorganized Worker",
        "Age 16 to 59 Years",
        "Indian Citizen"
    );

    $benefits=array(
        "Accidental Insurance",
        "Government Welfare Schemes",
        "Financial Support"
    );

    $documents=array(
        "Aadhaar Card",
        "Bank Passbook",
        "Mobile Number",
        "Passport Size Photo"
    );
}

elseif($scheme=="Post Matric Scholarship Scheme")
{
    $title="Post Matric Scholarship Scheme";
    $image="scholarship.jpg";

    $description="Post Matric Scholarship Scheme provides financial assistance to eligible students.";

    $eligibility=array(
        "Student",
        "Indian Citizen",
        "Eligible Income Criteria"
    );

    $benefits=array(
        "Scholarship Amount",
        "Educational Support",
        "Tuition Fee Assistance"
    );

    $documents=array(
        "Aadhaar Card",
        "Income Certificate",
        "Caste Certificate",
        "Bank Passbook"
    );
}

elseif($scheme=="PM Awas Yojana")
{
    $title="PM Awas Yojana";
    $image="pmawas.png";

    $description="PM Awas Yojana provides financial assistance for construction of houses.";

    $eligibility=array(
        "Indian Citizen",
        "Economically Weaker Section",
        "No Permanent House"
    );

    $benefits=array(
        "Financial Assistance",
        "Affordable Housing",
        "Government Subsidy"
    );

    $documents=array(
        "Aadhaar Card",
        "Income Certificate",
        "Bank Passbook",
        "Passport Size Photo"
    );
}

elseif($scheme=="PM Mudra Loan Yojana")
{
    $title="PM Mudra Loan Yojana";
    $image="mudra.jpg";

    $description="PM Mudra Loan Yojana provides loans for small businesses and startups.";

    $eligibility=array(
        "Business Owner",
        "Indian Citizen",
        "Small Enterprise"
    );

    $benefits=array(
        "Business Loan",
        "Low Interest Rate",
        "Financial Support"
    );

    $documents=array(
        "Aadhaar Card",
        "PAN Card",
        "Business Proof",
        "Bank Passbook"
    );
}

elseif($scheme=="Sukanya Samriddhi Yojana")
{
    $title="Sukanya Samriddhi Yojana";
    $image="sukanya.jpg";

    $description="Sukanya Samriddhi Yojana is a savings scheme for the girl child.";

    $eligibility=array(
        "Girl Child below 10 Years",
        "Indian Citizen",
        "Parent or Guardian"
    );

    $benefits=array(
        "High Interest Rate",
        "Tax Benefits",
        "Secure Savings"
    );

    $documents=array(
        "Birth Certificate",
        "Aadhaar Card",
        "Parent ID Proof",
        "Passport Size Photo"
    );
}

elseif($scheme=="Atal Pension Yojana")
{
    $title="Atal Pension Yojana";
    $image="atal.jpg";

    $description="Atal Pension Yojana provides guaranteed monthly pension after 60 years.";

    $eligibility=array(
        "Indian Citizen",
        "Age 18 to 40 Years",
        "Bank Account Holder"
    );

    $benefits=array(
        "Guaranteed Pension",
        "Financial Security",
        "Government Support"
    );

    $documents=array(
        "Aadhaar Card",
        "Bank Passbook",
        "Mobile Number",
        "Passport Size Photo"
    );
}

elseif($scheme=="PM Ujjwala Yojana")
{
    $title="PM Ujjwala Yojana";
    $image="ujjwala.jpg";

    $description="PM Ujjwala Yojana provides free LPG gas connections to eligible women.";

    $eligibility=array(
        "Female Applicant",
        "BPL Family",
        "Indian Citizen"
    );

    $benefits=array(
        "Free LPG Connection",
        "Clean Cooking Fuel",
        "Government Support"
    );

    $documents=array(
        "Aadhaar Card",
        "Ration Card",
        "Bank Passbook",
        "Passport Size Photo"
    );
}
elseif($scheme=="National Scholarship Scheme")
{
    $title="National Scholarship Scheme";
    $image="nationalscholarship.jpg";

    $description="National Scholarship Scheme provides financial assistance to deserving students for higher education.";

    $eligibility=array(
        "Indian Student",
        "Eligible Income Criteria",
        "Recognized Institution"
    );

    $benefits=array(
        "Scholarship Amount",
        "Educational Support",
        "Financial Assistance"
    );

    $documents=array(
        "Aadhaar Card",
        "Income Certificate",
        "Bonafide Certificate",
        "Bank Passbook"
    );
}

if($scheme=="Kisan Credit Card (KCC)")
{
    $title="Kisan Credit Card (KCC)";
    $image="kcc.jpg";

    $description="Kisan Credit Card provides farmers with easy access to short-term loans for agriculture.";

    $eligibility=array(
        "Farmer",
        "Indian Citizen",
        "Valid Aadhaar Card"
    );

    $benefits=array(
        "Low Interest Loan",
        "Crop Loan",
        "Flexible Credit"
    );

    $documents=array(
        "Aadhaar Card",
        "Land Record",
        "Bank Passbook",
        "Passport Size Photo"
    );
}

elseif($scheme=="PM SVANidhi Yojana")
{
    $title="PM SVANidhi Yojana";
    $image="svanidhi.jpg";

    $description="PM SVANidhi Yojana provides working capital loans to street vendors.";

    $eligibility=array(
        "Street Vendor",
        "Indian Citizen",
        "Valid Identity Proof"
    );

    $benefits=array(
        "Collateral Free Loan",
        "Digital Cashback",
        "Financial Assistance"
    );

    $documents=array(
        "Aadhaar Card",
        "Vendor Certificate",
        "Bank Passbook",
        "Mobile Number"
    );
}

elseif($scheme=="Stand-Up India Scheme")
{
    $title="Stand-Up India Scheme";
    $image="standup.jpg";

    $description="Stand-Up India Scheme provides loans to women and SC/ST entrepreneurs.";

    $eligibility=array(
        "Women Entrepreneur or SC/ST Entrepreneur",
        "Age Above 18 Years",
        "New Business"
    );

    $benefits=array(
        "Business Loan",
        "Financial Support",
        "Startup Assistance"
    );

    $documents=array(
        "Aadhaar Card",
        "PAN Card",
        "Business Plan",
        "Bank Passbook"
    );
}

elseif($scheme=="Startup India Scheme")
{
    $title="Startup India Scheme";
    $image="startupindia.jpg";

    $description="Startup India Scheme encourages innovation and supports entrepreneurs.";

    $eligibility=array(
        "Indian Citizen",
        "Startup or New Business",
        "Age Above 18 Years"
    );

    $benefits=array(
        "Startup Recognition",
        "Tax Benefits",
        "Funding Support",
        "Easy Registration"
    );

    $documents=array(
        "Aadhaar Card",
        "PAN Card",
        "Business Registration Certificate",
        "Bank Passbook"
    );
}

elseif($scheme=="Mahatma Jyotiba Phule Jan Arogya Yojana (MJPJAY)")
{
    $title="Mahatma Jyotiba Phule Jan Arogya Yojana (MJPJAY)";
    $image="mjpjay.jpg";

    $description="MJPJAY provides cashless medical treatment for eligible families in Maharashtra.";

    $eligibility=array(
        "Resident of Maharashtra",
        "Eligible Family",
        "Valid Aadhaar Card"
    );

    $benefits=array(
        "Cashless Treatment",
        "Free Hospitalization",
        "Health Insurance Coverage"
    );

    $documents=array(
        "Aadhaar Card",
        "Ration Card",
        "Income Certificate",
        "Passport Size Photo"
    );
}
?>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $title; ?></title>
<link rel="stylesheet" href="style.css">
<head>

    <style>
    .button-group{
        display:flex;
        gap:15px;
    }

    .apply-btn,
    .back-btn{
        width:150px !important;
        height:40px !important;
        display:inline-flex !important;
        justify-content:center;
        align-items:center;
        font-size:16px !important;
        text-decoration:none;
    }
    </style>

</head>
</head>

<body>

<div class="header">
    <img src="ashok.jpeg" class="logo" alt="Ashok Stambh">
    <h2>GOVERNMENT SCHEME FINDER SYSTEM</h2>
</div>

<div class="container">

    <h1><?php echo $title; ?></h1>

    <div class="details">

        <div class="image-box">
            <img src="<?php echo $image; ?>" class="scheme-img" alt="<?php echo $title; ?>">
        </div>

        <div class="info">

            <h2>Description</h2>
            <p><?php echo $description; ?></p>

            <h2>Eligibility</h2>
            <ul>
                <?php
                foreach($eligibility as $value)
                {
                    echo "<li>$value</li>";
                }
                ?>
            </ul>

            <h2>Benefits</h2>
            <ul>
                <?php
                foreach($benefits as $value)
                {
                    echo "<li>$value</li>";
                }
                ?>
            </ul>

            <h2>Documents Required</h2>
            <ul>
                <?php
                foreach($documents as $value)
                {
                    echo "<li>$value</li>";
                }
                ?>
            </ul>

            <div class="button-group">

                <a href="contact.php?scheme=<?php echo urlencode($title); ?>" class="apply-btn">
                    Apply Now
                </a>

                <a href="javascript:history.back()" class="back-btn">
                    Back
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>