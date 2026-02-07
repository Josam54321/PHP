<?php
    $conn = new mysqli('localhost', 'root', '', 'testingnow');
    $msg = "";
    
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if ($email == "" || $password == "") {
            $msg = "Fill all input";
        } else {
            $sql = "INSERT INTO users (email, password)
            VALUES ('$email', '$password')";
        
           if ($conn ->query($sql) === TRUE) {
             $msg = "Table inserted successfully";
           } else {
            $msg = "Error in creating database:" . $conn -> error;
           }
        }
           $conn -> close();
    }
?>
<h3 style="text-align:center;"><?php if($msg !==""){echo $msg;}?></h3>
<form action="" method="post">
    <input type="text" name="email" id=""><br>
    <input type="text" name="password" id=""><br>
    <input type="submit" value="Submit" name="submit">
</form>





<div class="table">
    <table border="1">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Email</th>
                <th>Password</th>
                <th>Date</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
        <?php
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) 

    {
        extract($row);
?>
            <tr>
                <td><?php echo $id;?></td>
                <td><?php echo $email;?></td>
                <td><?php echo $password;?></td>
                <td><?php echo $date;?></td>
                <td><button type="button">Delete</button></td>
            </tr>
            <?php
    }
} else {
    echo "0 results";
}
?>
        </tbody>
    </table>
</div>