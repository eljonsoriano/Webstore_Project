<?php 

$localHost = "localhost";
$userName = "root";
$passWord = null;
$dataBaseName = "online_store_db";

$Connect = mysqli_connect($localHost, $userName, $passWord, $dataBaseName);

if(!$Connect)
{
    die("Connection Failed: " . mysqli_connect_error());
}
?>