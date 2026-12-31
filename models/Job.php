<?php

class Job {
    public function getJobsList($profession, $experience, $technology) {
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

            $condition = "";
            if($profession != 0) {
                $condition .= " AND p.id = $profession ";
            }

            // TODO: EXPERIENCE FILTER
            if($experience != "") {
                if($experience == '0') {
                    $condition .= " AND j.experience = " . intval($experience);
                }

                if($experience == '5') {
                    $condition .= " AND j.experience = " . intval($experience);
                }
                
                if(strlen($experience) > 1) {
                    $experience_range_array = explode('-', $experience);
                    $experience_range_first = $experience_range_array[0];
                    $experience_range_last = $experience_range_array[1];
                    $condition .= " AND j.experience >= $experience_range_first AND j.experience <= $experience_range_last ";
                }
            }

            if($technology != 0) {
                $condition .= " AND (t1.id = $technology or t2.id = $technology) ";
            }

            $stmt = $pdo->prepare('SELECT  j.id AS job_id, p.name AS job_title, j.salary AS job_salary, j.description AS job_description, j.experience AS job_experience, jt.name AS job_type,
            CONCAT(t1.name, "," , t2.name)  AS job_techs,
            CASE j.state
                WHEN 1 THEN "active"
                WHEN 0 THEN "unactive"
                ELSE "unknown"
            END AS job_state
            FROM jobs AS j
            LEFT JOIN professions AS p ON p.id = j.profession_id
            LEFT JOIN job_types AS jt ON jt.id = j.type_id
            LEFT JOIN technologies t1 ON j.first_tech_id = t1.id
            LEFT JOIN technologies t2 ON j.second_tech_id = t2.id
            WHERE 1=1 ' . $condition);

            $stmt->execute();
            if(!$stmt) {
                throw new Exception('Could not request to database', 1);
            }

            $jobs = $stmt->fetchAll();
            
            return $jobs;
        } catch (Exception $e) {
            return array('error' => true, 'message' => $e->getMessage());
        } 
    }
}