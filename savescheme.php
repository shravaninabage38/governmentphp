<?php

session_start();

include("userdb.php");


if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}


$user_id = $_SESSION['user_id'];


if(isset($_GET['id']))
{

    $scheme_id = $_GET['id'];


    // Already saved check

    $check=mysqli_query($conn,

    "SELECT * FROM saved_schemes

    WHERE user_id='$user_id'

    AND scheme_id='$scheme_id'"

    );


    if(mysqli_num_rows($check)==0)
    {

        mysqli_query($conn,

        "INSERT INTO saved_schemes(user_id,scheme_id)

        VALUES('$user_id','$scheme_id')"

        );

    }


}


header("Location:savedscheme.php");

exit();


?>