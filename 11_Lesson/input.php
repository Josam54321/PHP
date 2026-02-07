

<?php
    require_once('../helpers/function.php');

    $msg = "";


    $title = 'Input';

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $quantity = input_data($_GET['quantity']);
        if (empty($quantity)) {
            $msg = "Quantity can not be empty";
        }

        if (!filter_var($quantity, FILTER_VALIDATE_INT)) {
            $msg = "Please enter numbers";
        }else{
            $msg = "Quantity is $quantity";
        }

        $price = input_data($_GET['price']);
        if (empty($price)) {
            $msg = "Price can not be empty";
        }



        // $msg = "Quantity is $quantity and price is $price";
    }

    // $quantity = filter_input(INPUT_GET, 'quantity', FILTER_VALIDATE_INT);
    // $price = filter_input(INPUT_GET, 'price', FILTER_SANITIZE_STRING);

    // $msg = "Quantity is $quantity and price is $price";




?>
    <?php require('../helpers/header.php')?>

    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>

    <form action="" method="get">
        <input type="text" name="quantity" id=""> <br><br>
        <input type="text" name="price" id=""><br><br>
        <input type="submit" value="Submit">
    </form>

    
    <?php require('../helpers/footer.php')?>
