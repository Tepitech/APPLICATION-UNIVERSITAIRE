<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "matbureau";

// Création de la connexion
$conn = new mysqli($servername, $username, $password, $database);

// Vérifier la connexion
if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}else{
    //echo"connected";
}
?>