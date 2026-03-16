<?php 
session_start();
require_once '../vendor/autoload.php';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
    // Remove the message from the session so that it become reusable

    // Output JavaScript code to display the message
    echo "<script>
            alert('$message');
          </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>InternalMeds</title>
    <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/base/vendor.bundle.base.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="images/logo.png" />
    <script src="js/jquery.min.js"></script>
    
</head>

<body>
    <div class="container-scroller">