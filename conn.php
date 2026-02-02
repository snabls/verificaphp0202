<?php
    $host = "localhost";
    $user = "admin";
    $pass = "admin";
    $db = "gestioneclubpadel";
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Connessione fallita: " . $conn->connect_error);
    }
?>