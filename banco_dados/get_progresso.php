<?php
$host = "localhost";
$db = "promocao_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  echo json_encode(["erro" => "Erro de conexão: " . $conn->connect_error]);
  exit;
}

// Sanitiza o telefone
$telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');

if (empty($telefone)) {
  echo json_encode(["erro" => "Telefone não fornecido."]);
  $conn->close();
  exit;
}

// Ajusta os nomes corretos das colunas
$stmt = $conn->prepare("SELECT vidas, roleta_usada, cartas_usadas FROM participantes WHERE telefone = ?");
$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $dados = $result->fetch_assoc();
  echo json_encode([
    "vidas" => (int)$dados['vidas'],
    "roleta" => (int)$dados['roleta_usada'],
    "cartas" => (int)$dados['cartas_usadas']
  ]);
} else {
  echo json_encode(["erro" => "Telefone não encontrado."]);
}

$stmt->close();
$conn->close();
?>
