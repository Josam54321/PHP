

<?php
    session_start();
    
    const EMAIL = 'datikvah@mail.com';
    const USERID = 'DTK1234';
    const PASSWORD = '2222';

    include_once('../helpers/function.php');

    if (is_user_authenticated()) {
        redirect('dashboard');
    }

    $msg = "";


    $title = 'Login System';

    if (isset($_POST['submit'])) {
        $user = input_data($_POST['user']);
        $password = input_data($_POST['password']);

        if (authenticate_useremail($user,$password)) {
            $_SESSION['email'] = EMAIL;
            $_SESSION['userid'] = USERID;
            redirect('dashboard');
        }elseif (authenticate_userid($user,$password)) {
            $_SESSION['email'] = EMAIL;
            $_SESSION['userid'] = USERID;
            redirect('dashboard');
        } else {
            $msg = "User Details is not correct";
        }
        
    }

    

?>
    <?php require('../helpers/header.php')?>

    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>

    <form action="" method="post">
        <input type="text" name="user" id="" placeholder="Enter Email or Userid"> <br><br>
        <input type="text" name="password" id="" placeholder="Enter Password"><br><br>
        <input type="submit" value="Submit" name="submit">
    </form>

    
    <?php require('../helpers/footer.php')?>
