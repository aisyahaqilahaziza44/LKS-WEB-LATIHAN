<?php
    $nilai = 85;
    $grade = "C";

    if ($nilai >= 90) {
        $grade = "A";
    } elseif ($nilai >= 80) {
        $grade = "B";
    }

    echo "Grade: $grade";
?>