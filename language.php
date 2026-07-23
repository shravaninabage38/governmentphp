<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}


if(isset($_GET['lang']))
{
    $_SESSION['lang'] = $_GET['lang'];
}


if(!isset($_SESSION['lang']))
{
    $_SESSION['lang'] = "english";
}


$lang = array();



/* ================= ENGLISH ================= */

if($_SESSION['lang']=="english")
{

$lang=array(

/* Home */

"home"=>"Home",
"about"=>"About Us",
"scheme"=>"Schemes",
"contact"=>"Contact Us",

"title"=>"GOVERNMENT SCHEME FINDER SYSTEM",

"find"=>"Find Government Schemes Easily",

"description"=>"Search Government Schemes, Check Eligibility and Apply Online in One Place.",

"search"=>"Search",

"search_placeholder"=>"Search Government Schemes",



/* Login */

"login"=>"Login",
"register"=>"Register",

"welcome"=>"Welcome Back!",

"login_account"=>"Login to your account",

"email_mobile"=>"Email or Mobile Number",

"enter_email"=>"Enter email or mobile",

"password"=>"Password",

"enter_password"=>"Enter password",

"newuser"=>"New User?",

"register_here"=>"Register here",



/* Register */

"create_account"=>"Create Your Account",

"fullname"=>"Full Name",

"age"=>"Age",

"mobile"=>"Mobile Number",

"gender"=>"Gender",

"email"=>"Email Address",

"occupation"=>"Occupation",

"income"=>"Annual Income",

"category"=>"Category",


"enter_fullname"=>"Enter your full name",

"enter_age"=>"Enter your age",

"enter_mobile"=>"Enter mobile number",

"enter_income"=>"Enter annual income",



/* Dropdown */

"select_gender"=>"Select Gender",

"select_occupation"=>"Select Occupation",

"select_category"=>"Select Category",


"male"=>"Male",

"female"=>"Female",

"other"=>"Other",


"student"=>"Student",

"farmer"=>"Farmer",

"employee"=>"Employee",

"business"=>"Business",


"general"=>"General",

"obc"=>"OBC",

"sc"=>"SC",

"st"=>"ST",


"already_account"=>"Already have an account?",



/* Scheme */

"government_scheme"=>"Government Schemes",

"view_details"=>"View Details",

"apply_now"=>"Apply Now",

"category_text"=>"Category",

"last_date"=>"Last Date",



/* About */

"about_title"=>"About Government Scheme Finder System",

"about_text"=>"Government Scheme Finder System helps users to find suitable government schemes according to their eligibility.",



/* Contact */

"contact_title"=>"Contact Us",

"name"=>"Name",

"message"=>"Message",

"send"=>"Send"



);

}

/* ================= MARATHI ================= */

elseif($_SESSION['lang']=="marathi")
{

$lang=array(

"home"=>"मुख्यपृष्ठ",
"about"=>"आमच्याबद्दल",
"scheme"=>"सरकारी योजना",
"contact"=>"संपर्क",

"title"=>"सरकारी योजना शोध प्रणाली",

"find"=>"तुमच्यासाठी योग्य सरकारी योजना शोधा",

"description"=>"सरकारी योजना शोधा, पात्रता तपासा आणि ऑनलाइन अर्ज करा.",

"search"=>"शोधा",

"search_placeholder"=>"सरकारी योजना शोधा",



"login"=>"लॉगिन",

"register"=>"नोंदणी",

"welcome"=>"पुन्हा स्वागत आहे!",

"login_account"=>"तुमच्या खात्यात लॉगिन करा",

"email_mobile"=>"ईमेल किंवा मोबाईल क्रमांक",

"enter_email"=>"ईमेल किंवा मोबाईल टाका",

"password"=>"पासवर्ड",

"enter_password"=>"पासवर्ड टाका",

"newuser"=>"नवीन वापरकर्ता?",

"register_here"=>"येथे नोंदणी करा",



"create_account"=>"तुमचे खाते तयार करा",

"fullname"=>"पूर्ण नाव",

"age"=>"वय",

"mobile"=>"मोबाईल क्रमांक",

"gender"=>"लिंग",

"email"=>"ईमेल पत्ता",

"occupation"=>"व्यवसाय",

"income"=>"वार्षिक उत्पन्न",

"category"=>"प्रवर्ग",


"enter_fullname"=>"पूर्ण नाव टाका",

"enter_age"=>"वय टाका",

"enter_mobile"=>"मोबाईल क्रमांक टाका",

"enter_income"=>"वार्षिक उत्पन्न टाका",



"select_gender"=>"लिंग निवडा",

"select_occupation"=>"व्यवसाय निवडा",

"select_category"=>"प्रवर्ग निवडा",


"male"=>"पुरुष",

"female"=>"महिला",

"other"=>"इतर",


"student"=>"विद्यार्थी",

"farmer"=>"शेतकरी",

"employee"=>"कर्मचारी",

"business"=>"व्यवसाय",


"general"=>"सर्वसाधारण",

"obc"=>"ओबीसी",

"sc"=>"एससी",

"st"=>"एसटी",


"already_account"=>"आधीपासून खाते आहे?",



"government_scheme"=>"सरकारी योजना",

"view_details"=>"तपशील पहा",

"apply_now"=>"आता अर्ज करा",

"category_text"=>"प्रवर्ग",

"last_date"=>"शेवटची तारीख",



"about_title"=>"सरकारी योजना शोध प्रणाली बद्दल",

"about_text"=>"ही प्रणाली वापरकर्त्यांना त्यांच्या पात्रतेनुसार योग्य सरकारी योजना शोधण्यास मदत करते.",



"contact_title"=>"आमच्याशी संपर्क साधा",

"name"=>"नाव",

"message"=>"संदेश",

"send"=>"पाठवा"


);

}



/* ================= HINDI ================= */


else
{

$lang=array(

"home"=>"होम",

"about"=>"हमारे बारे में",

"scheme"=>"सरकारी योजनाएं",

"contact"=>"संपर्क",

"title"=>"सरकारी योजना खोज प्रणाली",


"find"=>"अपने लिए सही सरकारी योजना खोजें",

"description"=>"सरकारी योजनाएं खोजें, पात्रता जांचें और ऑनलाइन आवेदन करें।",

"search"=>"खोजें",

"search_placeholder"=>"सरकारी योजना खोजें",


"login"=>"लॉगिन",

"register"=>"रजिस्टर",

"welcome"=>"वापसी पर स्वागत है!",

"login_account"=>"अपने खाते में लॉगिन करें",

"email_mobile"=>"ईमेल या मोबाइल नंबर",

"enter_email"=>"ईमेल या मोबाइल दर्ज करें",

"password"=>"पासवर्ड",

"enter_password"=>"पासवर्ड दर्ज करें",

"newuser"=>"नया उपयोगकर्ता?",

"register_here"=>"यहाँ रजिस्टर करें",



"create_account"=>"अपना खाता बनाएं",

"fullname"=>"पूरा नाम",

"age"=>"आयु",

"mobile"=>"मोबाइल नंबर",

"gender"=>"लिंग",

"email"=>"ईमेल पता",

"occupation"=>"व्यवसाय",

"income"=>"वार्षिक आय",

"category"=>"श्रेणी",


"enter_fullname"=>"पूरा नाम दर्ज करें",

"enter_age"=>"आयु दर्ज करें",

"enter_mobile"=>"मोबाइल नंबर दर्ज करें",

"enter_income"=>"वार्षिक आय दर्ज करें",



"select_gender"=>"लिंग चुनें",

"select_occupation"=>"व्यवसाय चुनें",

"select_category"=>"श्रेणी चुनें",


"male"=>"पुरुष",

"female"=>"महिला",

"other"=>"अन्य",


"student"=>"विद्यार्थी",

"farmer"=>"किसान",

"employee"=>"कर्मचारी",

"business"=>"व्यवसाय",


"general"=>"सामान्य",

"obc"=>"ओबीसी",

"sc"=>"एससी",

"st"=>"एसटी",


"already_account"=>"पहले से खाता है?",



"government_scheme"=>"सरकारी योजनाएं",

"view_details"=>"विवरण देखें",

"apply_now"=>"अभी आवेदन करें",

"category_text"=>"श्रेणी",

"last_date"=>"अंतिम तारीख",



"about_title"=>"सरकारी योजना खोज प्रणाली के बारे में",

"about_text"=>"यह प्रणाली उपयोगकर्ताओं को उनकी पात्रता के अनुसार सही सरकारी योजनाएं खोजने में मदद करती है।",



"contact_title"=>"संपर्क करें",

"name"=>"नाम",

"message"=>"संदेश",

"send"=>"भेजें"

);

}


?>