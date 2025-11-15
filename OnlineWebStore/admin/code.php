<?php
session_start();
include('../configuration/dbconnection.php');
include('../functions/myfunctions.php');

if(isset($_POST['btn_Category'])){

    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $description = $_POST['description'];
    $m_title = $_POST['m_title'];
    $m_description = $_POST['m_description'];
    $m_keywords = $_POST['m_keywords'];
    $status = isset($_POST['status']) ? '1':'0';
    $popular = isset($_POST['popular']) ? '1':'0';

    $image = $_FILES['image']['name'];
    $path = "../images";
    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time().'.'.$image_ext;

    $cate_query = "INSERT INTO categories (name,slug,description,image,m_title,m_description,m_keywords,status,popular)
    VALUES($name,$slug,$description,$filename,$m_title,$m_description,$m_keywords,$status,$popular)";

    $cate_query_run = mysqli_query($Connect,$cate_query);
    if($cate_query_run){
        move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$filename);
        redirect("categories.php", "Added Successfully");
    }
    else
    {
        redirect("categories.php", "Something Went Wrong");
    }
}


?>