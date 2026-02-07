<?php 
    include_once('data.php');

    $msg = "";

    if (isset($_POST['submit'])) {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];

        if ($firstname == "" || $lastname == "" || $email == "") {
            $msg = "Fill all input";
        } else {
            $query = $conn->query("SELECT email FROM users where email = '$email'");
            // $rows = $query -> fetch_assoc();
            if ($query -> num_rows > 0) {
                $msg = "Email is already existing in the database";
            } else {
                $sql = $conn -> query("INSERT INTO users (firstname, lastname, email) VALUES ('$firstname', '$lastname', '$email')");

                if ($sql) {
                    $msg = "Users $firstname $lastname register successfully";
                } else {
                    $msg = "Error in registing users";
                }
            }
    
        }
        
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>PHP CRUD Operation</h3>
    <form action="" method="post">
        <?php if ($msg != ""){ echo "<p style='color:green;'> $msg </p>"; } ?>
        <div class="form-group">
            <label for="">First Name</label><br><br>
            <input type="text" name="firstname" id="">
        </div> <br>
        <div class="form-group">
            <label for="">Last Name</label><br><br>
            <input type="text" name="lastname" id="">
        </div> <br>
        <div class="form-group">
            <label for="">Email</label><br><br>
            <input type="text" name="email" id="">
        </div> <br>
        <div class="form-group">
            <button type="submit" name="submit">Register</button>
        </div>
    </form>
</body>
</html>