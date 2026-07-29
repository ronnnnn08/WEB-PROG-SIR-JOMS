<?php
    $score = 85;
    $attendance = 80;

    if ($score >=80) {
        if ($attendance >= 85) {
            echo "Passed with honors";
        } else {
            echo "passed but needs to improve attendance";
        }
        
    } else {
        echo "Failed";
    }
    
?>