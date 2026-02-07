<?php
    session_start();

    include('../helpers/function.php');

    if (!is_user_authenticated()) {
        redirect('login');
    }

    $email = $_SESSION['email'];
    $userid = $_SESSION['userid'];
    echo "Welcome $email  <br><br>";
    echo "Your userid is $userid <br><br>";

    ?>

<a href="logout.php">logout</a>