<?php

require_once './templates/header.php';

if(isset($_SESSION['login_successful'])) {
    $_SESSION = array();
    header("Location: login.php");
}
