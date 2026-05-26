<?php

function getDB() {
    $host = "localhost";
    $user = "root"; 
    $pass = "";     
    $dbName = "login_users";

    $conn = new mysqli($host, $user, $pass, $dbName);

    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    return $conn;
}
?>