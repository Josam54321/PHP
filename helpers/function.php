<?php

function input_data($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $data;
}


function output($data) {
    echo '<pre>';
    print_r($data);
    echo '<pre>';
}


function redirect($url) {
    header("location: $url.php");
}

function authenticate_useremail($user, $password) {
    return $user == EMAIL && $password == PASSWORD;
}


function authenticate_userid($user, $password) {
    return $user == USERID && $password == PASSWORD;
}

function is_user_authenticated() {
    return isset($_SESSION['email']);
}