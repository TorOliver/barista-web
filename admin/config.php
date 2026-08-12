<?php
    require_once __DIR__ . '/../mysql-shim.php';

    $host = "127.0.0.1";
    $user = "root";
    $password = "root";
    $dbname = "a7905356_sigdb";
    mysql_connect($host, $user, $password) or die ("Connection attempt error!");
    mysql_select_db($dbname) or die ("Database connection error!");
?>