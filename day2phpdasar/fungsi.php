<?php

function luas_segitiga (float $alas, float $tinggi) {
    $luas = 0.5 * $alas * $tinggi;
    return $luas;
}

echo luas_segitiga(10, 5);

// fungsi tidak tahu berapa nilai yang akan dikirimkan atau input

function sum (... $input) {
    $result = 0;
    foreach ($input as $value) {
        $result += $value;
    }
    return $result;
}
echo "<br>";
echo sum(1, 2, 3, 4, 5, 6);