<?php

class JobController {
    function getJobsList($profession, $experience, $technology) {
        $jobs = new Job();
        $result = $jobs->getJobsList($profession, $experience, $technology);
        return $result;
    }
}