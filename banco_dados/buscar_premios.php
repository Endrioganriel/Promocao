<?php
session_start();

// Verifica se o usuário está autenticado
if (!isset($_SESSION['telefone'])) {
  echo json_encode(["erro" => "Usuário não autenticado"]);
  exit;
}

$telefone = $_SESSION['telefone'];

$host = "localhost";
$db = "promocao_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  echo json_encode(["erro" => "Erro de conexão"]);
  exit;
}

// Prepara a consulta SQL sem a coluna 'status'
$stmt = $conn->prepare("SELECT jogo, premio, data_hora FROM premios WHERE telefone = ? ORDER BY data_hora DESC");

if ($stmt === false) {
    // Exibe o erro detalhado
    die('Erro na preparação da consulta: ' . $conn->error);
}

$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();

$premios = [];
while ($row = $result->fetch_assoc()) {
  $premios[] = $row;
}

echo json_encode($premios);
$conn->close();
?>
