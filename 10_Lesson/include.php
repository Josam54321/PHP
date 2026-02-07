

<?php
    $msg = "";

    $title = 'Include';
?>
    <?php include('../helpers/header.php')?>

    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>

    <?php include('../helpers/footer.ph')?>
