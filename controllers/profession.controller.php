<?php 

class ProfessionController{
    public function getProfessionList() {
        $profession = new Profession();
        $result = $profession->getProfessionList();
        return $result;
    }
}