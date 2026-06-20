<?php

require_once "config/connection.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM jogos WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();
}

header("Location: list_games.php");
exit;