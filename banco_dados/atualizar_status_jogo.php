<?php
require_once("conexao.php");

$telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');
$jogo = $_POST['jogo'] ?? '';

if (empty($telefone) || empty($jogo)) {
  echo json_encode(["status" => "erro", "mensagem" => "Dados incompletos."]);
  exit;
}

$stmt = $conn->prepare("SELECT vidas, roleta_usada, cartas_usadas FROM participantes WHERE telefone = ?");
$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo json_encode(["status" => "erro", "mensagem" => "Usuário não encontrado."]);
  exit;
}

$usuario = $result->fetch_assoc();

if ($usuario['vidas'] <= 0) {
  echo json_encode(["status" => "erro", "mensagem" => "Sem vidas restantes."]);
  exit;
}

if (($jogo === 'roleta' && $usuario['roleta_usada'] == 1) || ($jogo === 'cartas' && $usuario['cartas_usadas'] == 1)) {
  echo json_encode(["status" => "erro", "mensagem" => "Este jogo já foi usado."]);
  exit;
}

// Atualiza a vida e o jogo correspondente
$update = $conn->prepare("
  UPDATE participantes SET 
    roleta_usada = IF(? = 'roleta', 1, roleta_usada),
    cartas_usadas = IF(? = 'cartas', 1, cartas_usadas),
    vidas = vidas - 1
  WHERE telefone = ?
");
$update->bind_param("sss", $jogo, $jogo, $telefone);
$update->execute();

if ($update->affected_rows > 0) {
  $novoStatus = [
    "vidas" => $usuario['vidas'] - 1,
    "roleta_usada" => $jogo === 'roleta' ? 1 : $usuario['roleta_usada'],
    "cartas_usadas" => $jogo === 'cartas' ? 1 : $usuario['cartas_usadas']
  ];
  echo json_encode(["status" => "ok", "mensagem" => "Status atualizado com sucesso.", "dados" => $novoStatus]);
} else {
  echo json_encode(["status" => "erro", "mensagem" => "Nenhuma alteração feita."]);
}

$conn->close();
?>
