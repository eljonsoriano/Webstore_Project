<?php
session_start();
include('../configuration/dbconnection.php');

if(isset($_POST['register_btn'])){
    $name = mysqli_real_escape_string($Connect,$_POST['name']);
    $email = mysqli_real_escape_string($Connect,$_POST['email']);
    $password = mysqli_real_escape_string($Connect,$_POST['password']);
    $cpassword = mysqli_real_escape_string($Connect,$_POST['cpassword']);

    //emails
    $check_email = "SELECT email FROM users WHERE email='$email'";
    $check_email_run = mysqli_query($Connect, $check_email);

    if(mysqli_num_rows($check_email_run) > 0)
    {
        $_SESSION['message'] = "The Email is already been used";
        header('Location: ../register.php');
    }
    else
    {
        //passwords
    if($password==$cpassword)
    {
        $insert_query = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')";
        $insert_query_run = mysqli_query($Connect,$insert_query);
        
        if($insert_query_run){
            $_SESSION['message'] = "Registered Successfully";
            header('Location: ../login.php');
        }
        else
        {
            $_SESSION['message'] = "error";
            header('Location: ../register.php');
        }
    }   
    else
    {
        $_SESSION['message'] = "The password entered did not match";
        header('Location: ../register.php');
    }
    }

}
else if (isset($_POST['login_btn'])){
    $email = mysqli_real_escape_string($Connect, $_POST['email']);
    $password = mysqli_real_escape_string($Connect, $_POST['password']);

    $login_query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $login_query_run = mysqli_query($Connect,$login_query);

    if(mysqli_num_rows($login_query_run) > 0)
    {
        $_SESSION['auth'] = true;

        $userdata = mysqli_fetch_array($login_query_run);
        $username = $userdata['name'];
        $useremail = $userdata['email'];
        $admin = $userdata['admin'];
        
        $_SESSION['auth_user']= [
            'name' => $username,
            'email' => $useremail
        ];

        $_SESSION['admin'] = $admin;
        if($admin == 1){
            $_SESSION['message']="Welcome";
            header('Location: ../admin/index.php');
        }else{
            $_SESSION['message'] = "Logged In Successfully";
            header('Location: ../index.php');
        }

        
    }
    else
    {
        $_SESSION['message']= "Invalid Credentials";
        header('Location: ../login.php');
    }
}

?>