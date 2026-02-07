

<?php
    $msg = "";

    $title = 'MySQLI GET Last ID';

    $conn = new mysqli('localhost', 'root', '', 'myblog');
    
    if ($conn -> connect_error) {
       echo "Connection Failed :" . $conn -> connect_error;
    }

    $sql =  "INSERT INTO users (names, email, gender, status, images, password)
VALUES ('Micheal Brown', 'brown@gmail.com', 'Male', 'Inactive', '', '1234')";


   if ($conn ->query($sql) === TRUE) {
    $last_id = $conn->insert_id;
    $msg = "New record created successfully. Last inserted ID is: " . $last_id;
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