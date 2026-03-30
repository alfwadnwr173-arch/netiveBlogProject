<?php

session_start();
$errors = [];
if (empty($_REQUEST["name"])) $errors["name"]= "Name Is Required";
if (empty($_REQUEST["email"])) $errors["email"]= "Email Is Required";
if (empty($_REQUEST["password"]) || empty($_REQUEST["pc"])){
 $errors["pw"]= "Password And Passowrd confirmation Is Required";
 }
else if ($_REQUEST["password"] != $_REQUEST["pc"]) {
 $errors["pc"]= " Passowrd confirmation must be equal to passowrd";

}
$name = htmlspecialchars(trim($_REQUEST["name"]));
$email = filter_var($_REQUEST["email"], FILTER_SANITIZE_EMAIL);
$password = htmlspecialchars($_REQUEST["password"]);
$password_confirmation = htmlspecialchars($_REQUEST["pc"]);
$phone = htmlspecialchars($_REQUEST["phone"]);


if(!empty($_REQUEST["email"]) && !filter_var($_REQUEST["email"], FILTER_VALIDATE_EMAIL))
    $errors["email"] ="Email Invalid Format Please Add aa@pp.com";
 

if(empty($errors)){
require_once('classes.php');
try {
   $rslt=Subscriber::register($name,$email,md5($password),$phone);
   header("location:index.php?msg=sr");
} catch (\Throwable $th) {
   
header("location:register.php?msg=ar");
}
}else{
    $_SESSION["errors"]=$errors;
    header("location:register.php");
}
