<?php
$host = "localhost";
$db = "promocao_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die(json_encode([
    "status" => "erro",
    "mensagem" => "Erro de conexão: " . $conn->connect_error
  ]));
}
?>
