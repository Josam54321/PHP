<?php
    $title = 'Foreach Loop';

    // $fruitsarr = ['Banana', 'Apple', 'Orange'];
    $fruitsarr = ['yellow'=>'orange', 'green'=>'Apple', 'red'=>'pineaple'];

    //  arsort($fruitsarr);
     krsort($fruitsarr)
    
?>
<!-- loops are conditions that repeat -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="../tables.css">
</head>
<body>
    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <div class="responsive">
        <table>
            <?php
                foreach ($fruitsarr as $key => $fruits) {
                    echo "<tr><td>$key</td><td>$fruits</td></tr>";
                }
            ?>
        </table>
    </div>
</body>
</html>