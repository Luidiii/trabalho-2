<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "catalogo";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

?>