<?php
require_once("conexao.php");

$telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');

if (empty($telefone)) {
  echo json_encode(["erro" => "Telefone não fornecido."]);
  exit;
}

$stmt = $conn->prepare("SELECT vidas, roleta_usada, cartas_usadas FROM participantes WHERE telefone = ?");
$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo json_encode(["erro" => "Usuário não encontrado."]);
  exit;
}

$usuario = $result->fetch_assoc();
echo json_encode($usuario);

$conn->close();
?>
