<?php

require_once './templates/header.php';

// REQUIREMENTS
require_once './environment.php';
require_once './helpers/mails.php';
require_once './helpers/passwords.php';
require_once './controllers/user.controller.php';
require_once './models/User.php';

$template_title = "Register";
$template_message = "Register completed successfully";

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $surname  = trim($_POST['surname'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $password   = trim($_POST['password'] ?? '');
    $repassword   = trim($_POST['repassword'] ?? '');

    if ($name && $surname && $email && $password && $repassword) {
        $data = array("name" => $name, "surname" => $surname, "email" => $email, "password" => $password, "repassword" => $repassword);

        $user_controller = new UserController();
        $register = $user_controller->register($data);

        if (isset($register['error']) && $register['error'] == true) {
            $error = $register['message'];
        } else {
            $_SESSION['register_successful'] = true;
            header("Location: register.php");
        }
    }
}


if (!isset($_SESSION['register_successful'])) {
    require_once './templates/auth/register.php';
} else {
    require_once './templates/messages/success.php';
}

require_once './templates/footer.php';
