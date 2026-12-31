<?php

require_once './templates/header.php';

// REQUIREMENTS
require_once './environment.php';
require_once './helpers/mails.php';
require_once './helpers/passwords.php';
require_once './controllers/user.controller.php';
require_once './models/User.php';

$template_title = "Login";
$template_message = "Login completed successfully";

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = trim($_POST['email'] ?? '');
    $password   = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $data = array("email" => $email, "password" => $password);

        $user_controller = new UserController();
        $login = $user_controller->login($data);

        if (isset($login['error']) && $login['error'] == true) {
            $error = $login['message'];
        } else {
            // TODO: FIND USER DATA BY EMAIL
            $user_data = $user_controller->get_user_data_by_user_id($login['data']);
            if (isset($user_data['error'])) {
                $error = $login['message'];
            }

            $_SESSION['login_successful'] = true;
            $_SESSION['user'] = $user_data;

            header("Location: index.php");
        }
    }
}

if (!isset($_SESSION['login_successful'])) {
    require_once './templates/auth/login.php';
} else {
    require_once './templates/messages/success.php';
}

require_once './templates/footer.php';
