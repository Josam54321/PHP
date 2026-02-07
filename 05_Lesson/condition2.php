<?php
    if(isset($_POST['submit'])){
        $password = $_POST['password'];

        if ($password == '') {
            echo 'Fill all input';
        }elseif ($password == 'Datikvah') {
            echo "Password is correct";
        }else {
            echo 'Invalid Password';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions with input</title>
</head>
<body>
    <form action="" method="post">
        <label for="">Password</label> <br><br>
        <input type="password" name="password" id=""><br><br>
        <input type="submit" value="Submit" name="submit">
    </form>
</body>
</html>