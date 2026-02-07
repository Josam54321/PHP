

<?php

    $msg = "";


    $title = 'Cookie';

    $cookie_name = 'Username';
    $name = 'James Carter';

    setcookie($cookie_name, $name, time() + 3600, '/');

    echo $_COOKIE['Username'];



?>
    <?php require('../helpers/header.php')?>

    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>

    
    <?php require('../helpers/footer.php')?>
