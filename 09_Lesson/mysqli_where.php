<?php
    $msg = "";

    $title = 'MySQLI Delete';

    $conn = new mysqli('localhost', 'root', '', 'myblog');
    
    if ($conn -> connect_error) {
       echo "Connection Failed :" . $conn -> connect_error;
    }

   
?>
<!-- MySqli object orinted  -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="../tables.css">
</head>
<body>
    <h1 style="text-align:center;">Beginners Course in PHP: <?= $title ?></h1>
    <h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>
    <div class="responsive">
        <table>
        <?php
        $sql = "UPDATE users SET email = 'john@gmail.com' where id =6 ";
        if ($conn->query($sql) === TRUE) {
            echo "Data Updated succesfully";
        } else {
            echo "Error updating record: " . $conn->error;
        }
        
    ?>
        
        </table>
    </div>
   
</body>
</html>