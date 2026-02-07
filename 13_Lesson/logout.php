<?php
session_start();
    include_once('../helpers/function.php');

    session_destroy();

    redirect('login');