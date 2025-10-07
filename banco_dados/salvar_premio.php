<?php
include 'conexao.php'; // inclui a conexão com o banco

$telefone = $_POST['telefone'] ?? '';
$jogo     = $_POST['jogo'] ?? '';
$premio   = $_POST['premio'] ?? '';

if (!$telefone || !$jogo || !$premio) {
  http_response_code(400);
  echo "Dados incompletos.";
  exit;
}

// Evita duplicidade (um prêmio por jogo por telefone)
$stmt = $conn->prepare("SELECT COUNT(*) FROM premios WHERE telefone = ? AND jogo = ?");
$stmt->bind_param("ss", $telefone, $jogo);
$stmt->execute();
$stmt->bind_result($existe);
$stmt->fetch();
$stmt->close();

if ($existe) {
  echo "Prêmio já registrado para este jogo.";
  exit;
}

// Insere novo prêmio
$stmt = $conn->prepare("INSERT INTO premios (telefone, jogo, premio) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $telefone, $jogo, $premio);

if ($stmt->execute()) {
  echo "Prêmio salvo com sucesso.";
} else {
  http_response_code(500);
  echo "Erro ao salvar.";
}

$stmt->close();
$conn->close();
?>
