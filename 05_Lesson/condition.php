<?php

//conditions are statement that enable us to decide

    $password = 'Datikvah';
    $keyaccess = 'World';

    if ($password == 'Datikvah' && $keyaccess == 'Word') {
        echo 'Access granted';
    }elseif ($password == 'Datikvah' || $keyaccess == 'Word') {
        echo 'Access granted partly';
    }else{
        echo 'Password and Access Key is incorrect';
    }
?>

