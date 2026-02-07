<?php
    // $result == "";
    if(isset($_POST['submit'])){
        $password = $_POST['password'];
        $key = $_POST['key'];

        if ($password == "Datikvah") {
            echo 'Access granted </br>';
           
            $result = $key == 'World' ?  "Welcome to Dashboard" : "Access denied into Dashboard";

        echo $result;
            
        }else{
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
        <label for="">Keys</label> <br><br>
        <input type="text" name="key" id=""><br><br>

        <label for="">Password</label> <br><br>
        <input type="text" name="password" id=""><br><br>

        <input type="submit" value="Submit" name="submit">
    </form>
</body>
</html>