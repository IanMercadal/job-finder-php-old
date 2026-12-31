<?php 

class TechnologyController{
    public function getTechnologiesList() {
        $technology = new Technology();
        $result = $technology->getTechnologiesList();
        return $result;
    }
}