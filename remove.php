<?php

session_start();

include("userdb.php");


if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
    exit();
}


if(isset($_GET['id']))
{

    $save_id = $_GET['id'];


    $delete = mysqli_query($conn,

    "DELETE FROM saved_schemes 
     WHERE id='$save_id'"

    );


    if($delete)
    {
        header("Location:savedscheme.php");
        exit();
    }
    else
    {
        echo "Delete Error : ".mysqli_error($conn);
    }

}

else
{
    echo "ID Missing";
}

?>