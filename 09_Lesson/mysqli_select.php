

<?php
    $msg = "";

    $title = 'MySQLI SELECT';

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
        $sql = "SELECT * FROM users";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // output data of each row
            while($row = $result->fetch_assoc()) 
            
            {
                echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['names']."</td>
                <td>".$row['email']."</td>
                </tr>";
            }
        } else {
            echo "0 results";
        }
    ?>
        
        </table>
    </div>
   
</body>
</html>