<?php
$host = "localhost";
$db = "promocao_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Erro de conexão: " . $conn->connect_error);
}

$telefone = $_POST['telefone'] ?? '';
$vidas = $_POST['vidas'] ?? null;
$roleta = $_POST['roleta'] ?? null;
$cartas = $_POST['cartas'] ?? null;

// Lista de telefones autorizados
$telefonesAutorizados = [
  '11999999999', '11988888888', '11977777777',
  '11111111111', '22222222222', '33333333333',
  '99999999999', '92992644451', '12121212121'
];

// Verifica se o telefone está na lista de autorizados
if (!in_array($telefone, $telefonesAutorizados)) {
  echo json_encode([
    "status" => "erro",
    "mensagem" => "Telefone não autorizado para participar da promoção."
  ]);
  exit;
}

if (!$telefone) {
  echo json_encode([
    "status" => "erro",
    "mensagem" => "Telefone é obrigatório."
  ]);
  exit;
}

// Verifica se o telefone já está registrado no banco
$checkTelefone = $conn->prepare("SELECT id FROM participantes WHERE telefone = ?");
$checkTelefone->bind_param("s", $telefone);
$checkTelefone->execute();
$checkTelefone->store_result();

if ($checkTelefone->num_rows == 0) {
  // Se o telefone não existir no banco, retorna erro
  echo json_encode([
    "status" => "erro",
    "mensagem" => "Telefone não registrado na promoção."
  ]);
  exit;
}

$checkTelefone->close();

// Monta query dinamicamente conforme os dados enviados
$campos = [];
$tipos = "";
$valores = [];

if (!is_null($vidas)) {
  $campos[] = "vidas = ?";
  $tipos .= "i";
  $valores[] = (int)$vidas;
}

if (!is_null($roleta)) {
  $campos[] = "roleta_usada = ?";
  $tipos .= "i";
  $valores[] = ($roleta == 1) ? 1 : 0;
}

if (!is_null($cartas)) {
  $campos[] = "cartas_usadas = ?";
  $tipos .= "i";
  $valores[] = ($cartas == 1) ? 1 : 0;
}

if (count($campos) > 0) {
  $sql = "UPDATE participantes SET " . implode(", ", $campos) . " WHERE telefone = ?";
  $tipos .= "s";
  $valores[] = $telefone;

  $stmt = $conn->prepare($sql);
  $stmt->bind_param($tipos, ...$valores);

  if ($stmt->execute()) {
    echo json_encode([
      "status" => "ok",
      "mensagem" => "Progresso atualizado com sucesso."
    ]);
  } else {
    echo json_encode([
      "status" => "erro",
      "mensagem" => "Erro ao atualizar: " . $stmt->error
    ]);
  }
} else {
  echo json_encode([
    "status" => "erro",
    "mensagem" => "Nenhum dado para atualizar."
  ]);
}

$conn->close();
?>
