<?php

// function hitung ($a, $b, $op) {
//     if ($op == "+") {
//         return $a + $b;
//     }
//     else if ($op == "-") {
//         return $a - $b;
//     }
//     else if ($op == "*") {
//         return $a * $b;
//     }
//     else if ($op == "/") {
//        if ($b == 0) {
//             return "Tidak bisa dibagi dengan nol";
//         } else {
//             return $a / $b; }
//     } else {
//         return "Operator tidak valid";
//     }
// }

// echo hitung(10, 5, "+");
// echo "<br>";


$siswa = [
    "Aisyah aqilah aiza",
    "2617204",
    "teknik informatika",
    "smk 26"
]


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>siswa</title>
</head>
<body>
    
<h1>Data Siswa</h1>

<ul>
    <?php foreach ($siswa as $s) : ?>
       <li> <?=  $s ; ?></li> 
    <?php endforeach; ?>
   
</ul>


</body>
</html>




<?php 
$data = [
    ["nama" => "aisyah", "nilai" => 90],
    ["nama" => "aqilah", "nilai" => 89],
    ["nama" => "aziza", "nilai" => 99],
    ["nama" => "qila", "nilai" => 100],
    ["nama" => "ais", "nilai" => 99],
];

$total = 0;
foreach ($data as $d) {
    $total = $total + $d['nilai'];
}

$rata = $total / count($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data</title>
</head>
<body>
    <h1 text align="center">Data Siswa</h1> <hr>

    <table border = "1">

    <tr>
        <th> Nama </th>
        <th> Nilai </th>
    </tr>

    <?php foreach ($data as $d) : ?>
        <?php $warna = $d['nilai'] >= 90 ? "green" : "red" ?> )
        <tr>
            <td style="color: <?= $warna ?>"> <?=  $d['nama'] ; ?></td>
            <td style="color: <?= $warna ?>"> <?=  $d['nilai'] ; ?></td>
        </tr>
    <?php endforeach; ?>

    </table>

    <p> Rata - rata : <?=  round($rata, 1) ?></p>
</body>
</html>
