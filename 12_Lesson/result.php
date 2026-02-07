

<?php
    session_start();

    $msg = "";



    $title = 'Display Session';

    $msg = $_SESSION['email'];
    
?>
    <?php require('../helpers/header.php')?>

    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>

    
    <?php require('../helpers/footer.php')?>
