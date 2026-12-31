<?php

class User {
    public function login($email, $password) {
        try {
            // PDO Connection
            $dsn = "mysql:host=".HOST.";dbname=".DB.";charset=".CHARSET;
            $pdo = new PDO($dsn, USER, PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            if(!$pdo) {
                throw new Exception('Could not connect to database', 1);
            }

            $stmt = $pdo->prepare('SELECT * FROM users as u WHERE u.email = :email');
            if(!$stmt) {
                throw new Exception('Could not request to database', 1);
            }

            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();
            if(!$user) {
                return array('error' => true, 'message' => 'Email not found');
            }

            if(!password_verify($password, $user['password'])) {
                return array('error' => true, 'message' => 'Password incorrect');
            }

            return array('data' => $user['id']);
        } catch (Exception $e) {
            return array('error' => true, 'message' => $e->getMessage());
        }
    }

    public function register($name, $surname, $email, $password) {
        try {
            // PDO Connection
            $dsn = "mysql:host=".HOST.";dbname=".DB.";charset=".CHARSET;
            $pdo = new PDO($dsn, USER, PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            if(!$pdo) {
                throw new Exception('Could not connect to database', 1);
            }

            // VALIDATE EMAIL DOES NOT EXIST
            $stmt = $pdo->prepare('SELECT * FROM users as u WHERE u.email = :email');
            if(!$stmt) {
                throw new Exception('Could not request to database', 1);
            }

            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();
            if($user && $user['email'] == $email) {
                return array('error' => true, 'message' => 'Email repeated');
            }

            // INSERT USER
            $sql = "INSERT INTO users (name, surname, email, password) VALUES (:name, :surname, :email , :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['name' => $name, 'surname' => $surname, 'email' => $email, 'password' => $password]);
            
            return array('data' => true);
        } catch (Exception $e) {
            return array('error' => true, 'message' => $e->getMessage());
        }
    }

    public function get_user_data_by_user_id($user_id) {
        try {
            // PDO Connection
            $dsn = "mysql:host=".HOST.";dbname=".DB.";charset=".CHARSET;
            $pdo = new PDO($dsn, USER, PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            if(!$pdo) {
                throw new Exception('Could not connect to database', 1);
            }

            // VALIDATE EMAIL DOES NOT EXIST
            $stmt = $pdo->prepare('SELECT name, surname, email FROM users WHERE id = :user_id');
            if(!$stmt) {
                throw new Exception('Could not request to database', 1);
            }

            $stmt->execute(['user_id' => $user_id]);
            $user = $stmt->fetch();
            if(!$user) {
                return array('error' => true, 'message' => 'User not found');
            }
            
            return array('data' => $user);
        } catch (Exception $e) {
            return array('error' => true, 'message' => $e->getMessage());
        } 
    }
}
