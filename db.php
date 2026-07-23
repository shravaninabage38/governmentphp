<?php
$conn = mysqli_connect("localhost","root","","goverment_scheme");

if(!$conn)
{
    die("Database Connection Failed : ".mysqli_connect_error());
}
?>