<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Job Finder</title>

    <!-- <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap' rel='stylesheet'> -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap" rel="stylesheet">

    <link rel='stylesheet' href='./css/style.css'>
</head>

<body>

    <header class='header border-bottom'>
        <h1 class='text-center'>Job Finder</h1>
    </header>

    <?php
        ob_start();
        session_start();

        // echo '<pre>';
        // print_r($_SESSION);
        // echo '</pre>';
        
        // $_SESSION = array();
        // die();
        
        // ACTIVE SIDEBAR LINK
        $path = $_SERVER['PHP_SELF'];
        $file = pathinfo($path, PATHINFO_FILENAME);
    ?>

    <main>
        <?php 
            require_once 'sidebar.php'; 
            require_once 'mobile-nav.php'; 
        ?>