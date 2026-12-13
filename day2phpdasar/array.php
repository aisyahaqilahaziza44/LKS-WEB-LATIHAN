<?php

$angka = [1, 2, 3, 4, 5];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan array</title>
    <style>
        div {
            background-color: salmon;
            width: 50px;
            height: 50px;
            text-align: center;
            line-height: 50px;
            margin: 3px;
            float: left;
            flex-direction: row;
        }
        </style>
</head>
<body>
   
<?php for ($i = 0; $i < count($angka); $i++) { ?>
    <div> <?php echo $angka [$i]; ?> </div>
<?php } ?>

<br>

<?php foreach ( $angka as $value) { ?>
    <div> <?php echo $value ."<br />" ?> </div>
<?php } ?>

<br
<?php foreach ($angka as $value) : ?>
    <div> <?=  $value ?></div>
    <?php endforeach; ?>

</body>
</html>


