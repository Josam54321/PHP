<?php 

// execute blocks of codes

    function sum($password, $key)  {
        if ($password == "Datikvah") {
            return 'Access granted </br>';
           
            $result = $key == 'World' ?  "Welcome to Dashboard" : "Access denied into Dashboard";

            return $result;
            
        }else{
            return 'Invalid Password';
        }
    }

    // echo sum('Datikvah', 'World');

    if (isset($_POST['submit'])) {
        $password = $_POST['password'];
        $key = $_POST['key'];
        $output = sum($password, $key);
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
        <h1><?= $output ?></h1>
        <label for="">Keys</label> <br><br>
        <input type="text" name="key" id=""><br><br>

        <label for="">Password</label> <br><br>
        <input type="text" name="password" id=""><br><br>

        <input type="submit" value="Submit" name="submit">
    </form>
</body>
</html>