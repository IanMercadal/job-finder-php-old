<?php

class UserController {
    public function login($data) : array {
        $result = array();
        $checked_data = self::check_data($data);

        if(!$checked_data['email']) {
            $result = array('error' => true, 'message' => 'Email is mandatory');
            return $result;
        }

        if(!$checked_data['password']) {
            $result = array('error' => true, 'message' => 'Password is mandatory');
            return $result;
        }
        
        // VALIDATE EMAIL
        $email_validated = validate_email($checked_data['email']);
        if(!$email_validated) {
            $result = array('error' => true, 'message' => 'Introduced email is not valid');
            return $result;
        }

        $user = new User();
        $login = $user->login($checked_data['email'], $checked_data['password']);
        if(isset($login['error'])) {
            $result = array('error' => true, 'message' => $login['message']);
            return $result;
        }

        $result = array('data' => $login['data']);
        return $result;
    }

    public function register($data) : array {
        $result = array();
        $checked_data = self::check_data($data);

        if(!$checked_data['name']) {
            $result = array('error' => true, 'message' => 'Name is mandatory');
            return $result;
        }

        if(!$checked_data['surname']) {
            $result = array('error' => true, 'message' => 'Surname is mandatory');
            return $result;
        }

        if(!$checked_data['email']) {
            $result = array('error' => true, 'message' => 'Email is mandatory');
            return $result;
        }

        if(!$checked_data['password']) {
            $result = array('error' => true, 'message' => 'Password is mandatory');
            return $result;
        }

        if(!$checked_data['repassword']) {
            $result = array('error' => true, 'message' => 'Repeated password is mandatory');
            return $result;
        }

        // VALIDATE EMAIL
        $email_validated = validate_email($checked_data['email']);
        if(!$email_validated) {
            $result = array('error' => true, 'message' => 'Introduced email is not valid');
            return $result;
        }

        // VALIDATE PASSWORD AND REPASSWORD ARE THE SAME
        $identical_passwords = check_identical_passwords($checked_data['password'], $checked_data['repassword']);
        if(!$identical_passwords) {
            $result = array('error' => true, 'message' => 'Repeated password is not the same');
            return $result;
        }
    
        // VALIDATE PASSWORD IS SAFE ENOUGH
        $validate_secure_password = validate_secure_password($checked_data['password']);
        if(!$validate_secure_password) {
            $result = array('error' => true, 'message' => 'Introduced password is weak');
            return $result;
        }

        // ENCRYPT PASSWORD
        $checked_data['password'] = encrypt_password($checked_data['password']);

        $user = new User();
        $register = $user->register($checked_data['name'], $checked_data['surname'], $checked_data['email'], $checked_data['password']);
        if(isset($register['error'])) {
            $result = array('error' => true, 'message' => $register['message']);
            return $result;
        }

        $result = array('data' => true);
        return $result;
    }   

    public function get_user_data_by_user_id($user_id) : array {
        $result = array();

        $user = new User();
        $data = $user->get_user_data_by_user_id($user_id);

        if(isset($data['error'])) {
            $result = array('error' => true, 'message' => $data['message']);
            return $result;
        }

        $result = $data['data'];
        return $result;
    }

    public static function check_data($data) : array {
        $result = array();

        $result['user_id']      = isset($data['user_id']) ? $data['user_id'] : false;
        $result['name']         = isset($data['name']) ? $data['name'] : false;
        $result['surname']      = isset($data['surname']) ? $data['surname'] : false;
        $result['email']        = isset($data['email']) ? $data['email'] : false;
        $result['password']     = isset($data['password']) ? $data['password'] : false;
        $result['repassword']   = isset($data['repassword']) ? $data['repassword'] : false;
        
        return $result;
    }   
}