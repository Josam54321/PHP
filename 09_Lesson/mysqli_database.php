

<?php
    $msg = "";

    $title = 'MySQLI Connection';

    $conn = new mysqli('localhost', 'root', '');
    
    if ($conn -> connect_error) {
       echo "Connection Failed :" . $conn -> connect_error;
    }

   $sql = "CREATE DATABASE myblog";

   if ($conn ->query($sql) === TRUE) {
     $msg = "Database successfully created";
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