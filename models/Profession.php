<?php

class Profession {
    public function getProfessionList() {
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
    
            $stmt = $pdo->prepare('SELECT * FROM professions');
    
            $stmt->execute();
            if(!$stmt) {
                throw new Exception('Could not request to database', 1);
            }
    
            $result = $stmt->fetchAll();
            
            return $result;
        } catch (Exception $e) {
            return array('error' => true, 'message' => $e->getMessage());
        } 
    }

}