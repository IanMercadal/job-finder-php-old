<?php
function check_identical_passwords($password, $repassword): bool {
    if ($password != $repassword) {
        return false;
    }
    return true;
}

function validate_secure_password($password) : bool {
    $password = trim($password);

    if ($password == '') {
        return false;
    }

    if (strlen($password) < 8) {
        return false;
    }

    preg_match_all('/\d/', $password, $min_numbers);
    if (count($min_numbers) >= 2) {
        return false;
    }

    $capital_letter = preg_match('/[A-Z]/', $password);
    if (!$capital_letter) {
        return false;
    }

    $special_character = preg_match('/[^a-zA-Z\d]/', $password);
    if (!$special_character) {
        return false;
    }

    return true;
}

function encrypt_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}
