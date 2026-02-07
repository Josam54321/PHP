

<?php

    $msg = "";

    include_once('../helpers/function.php');

    $title = 'Session';

    session_start();

    // Set Variables

    $_SESSION['username'] = 'James Carter';
    $_SESSION['id'] = '12';
    $_SESSION['email'] = 'James@gmail.com';

    output($_SESSION['id'])
?>
    <?php require('../helpers/header.php')?>

    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>

    
    <?php require('../helpers/footer.php')?>
