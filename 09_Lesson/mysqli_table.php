

<?php
    $msg = "";

    $title = 'MySQLI Table';

    $conn = new mysqli('localhost', 'root', '', 'myblog');
    
    if ($conn -> connect_error) {
       echo "Connection Failed :" . $conn -> connect_error;
    }

    $sql = "CREATE TABLE users (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        names VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        gender VARCHAR(50),
        status VARCHAR(50),
        images VARCHAR(255),
        password VARCHAR(255),
        date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";

   if ($conn ->query($sql) === TRUE) {
     $msg = "Table successfully created";
   } else {
    $msg = "Error in creating database:" . $conn -> error;
   }

   $conn -> close();
   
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
</body>
</html>