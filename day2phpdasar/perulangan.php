<?php

// $level = 1;
// $levelMaks = 15;

// perulangan while
// while ($level < $levelMaks) {
//     echo "Level saat ini: $level <br>";
//     $level++;
// }   

$umur = 15;
$umurSekolaj = 21;

echo "WHILE LOOP <br>";
while ($umur < $umurSekolaj) {
    echo "Umur saat ini : $umur <br>";
    $umur ++;
}
echo "FOR LOOP";
// FOR LOOP
$tinggi = 150;
$tinggiMaks= 180;

// for($tinggi; $tinggi <= $tinggiMaks; $tinggi++) {
//     echo "<br> Tinggi saat ini: $tinggi <br>";
// }

echo "DO WHILE LOOP <br>";
// DO WHILE LOOP
do {
    echo "Umur aktif saat ini: $umur <br>";
    $umur++;
} while ($umur < $umurSekolaj);