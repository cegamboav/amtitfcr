<?php

session_start();

if(!empty($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit;
}

header("Location: login.php");
exit;