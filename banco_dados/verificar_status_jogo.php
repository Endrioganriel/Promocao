<?php
require_once("conexao.php");

$telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');
$jogo = $_POST['jogo'] ?? '';

// Log de depuração para verificar os dados
error_log("Telefone: " . $telefone);
error_log("Jogo: " . $jogo);

if (empty($telefone) || empty($jogo)) {
  echo json_encode(["status" => "erro", "mensagem" => "Dados incompletos."]);
  exit;
}

// Busca os dados do jogador
$stmt = $conn->prepare("SELECT vidas, roleta_usada, cartas_usadas FROM participantes WHERE telefone = ?");
$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo json_encode(["status" => "erro", "mensagem" => "Usuário não encontrado."]);
  exit;
}

$usuario = $result->fetch_assoc();

// Verifica se o jogo já foi usado
$jogoUsado = false;

if ($jogo === 'roleta') {
  $jogoUsado = $usuario['roleta_usada'] == 1;
} elseif ($jogo === 'cartas') {
  $jogoUsado = $usuario['cartas_usadas'] == 1;
} else {
  echo json_encode(["status" => "erro", "mensagem" => "Jogo inválido."]);
  exit;
}

// Atualiza o status do jogo (se ainda não foi usado) e decrementa a vida
if (!$jogoUsado && $usuario['vidas'] > 0) {
  // Atualiza o status do jogo como "usado" e decrementa uma vida
  $update = $conn->prepare("UPDATE participantes SET 
                            roleta_usada = IF(? = 'roleta', 1, roleta_usada), 
                            cartas_usadas = IF(? = 'cartas', 1, cartas_usadas),
                            vidas = vidas - 1 
                            WHERE telefone = ?");
  $update->bind_param("sss", $jogo, $jogo, $telefone);
  $update->execute();

  echo json_encode([
    "status" => "ok",
    "mensagem" => "Jogo realizado com sucesso!",
    "dados" => [
      "vidas" => $usuario['vidas'] - 1,
      "roleta_usada" => $jogo === 'roleta' ? 1 : $usuario['roleta_usada'],
      "cartas_usadas" => $jogo === 'cartas' ? 1 : $usuario['cartas_usadas']
    ]
  ]);
} else {
  echo json_encode(["status" => "erro", "mensagem" => "Este jogo já foi usado ou o usuário não tem vidas restantes."]);
}

$conn->close();
?>
