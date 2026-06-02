<?php

$server = "MySQL-8.4";
$user = "root";
$password = "";
$dbname = "korocki";

$cms = new mysqli($server, $user, $password, $dbname);

if($cms->connect_error){
    die("Ошибка подключения");
}

?>