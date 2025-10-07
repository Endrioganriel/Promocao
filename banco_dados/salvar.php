<?php
session_start();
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

// Lista de telefones autorizados
$telefonesAutorizados = [
  '11999999999', '11988888888', '11977777777',
  '11111111111', '22222222222', '33333333333',
  '99999999999', '92992644451', '12121212121'
];

// Sanitiza os dados de entrada
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');

// Verificação básica
if (empty($nome) || empty($email) || empty($telefone)) {
  echo json_encode([
    "status" => "erro",
    "mensagem" => "Todos os campos são obrigatórios."
  ]);
  $conn->close();
  exit;
}

// Verifica se o telefone está na lista de autorizados
if (!in_array($telefone, $telefonesAutorizados)) {
  echo json_encode([
    "status" => "erro",
    "mensagem" => "Telefone não autorizado para participar da promoção."
  ]);
  $conn->close();
  exit;

}
$_SESSION['telefone'] = $telefone;


// Verifica se o telefone já está cadastrado
$check = $conn->prepare("SELECT * FROM participantes WHERE telefone = ?");
$check->bind_param("s", $telefone);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
  // Usuário já existe
  $dados = $result->fetch_assoc();
  echo json_encode([
    "status" => "existe",
    "mensagem" => "Usuário já cadastrado.",
    "dados" => $dados
  ]);
} else {
  // Cadastra novo usuário
  $stmt = $conn->prepare("INSERT INTO participantes (nome, email, telefone, vidas, roleta_usada, cartas_usadas)
                          VALUES (?, ?, ?, 2, 0, 0)");
  $stmt->bind_param("sss", $nome, $email, $telefone);

  if ($stmt->execute()) {
    echo json_encode([
      "status" => "novo",
      "mensagem" => "Cadastro realizado com sucesso!",
      "dados" => [
        "nome" => $nome,
        "email" => $email,
        "telefone" => $telefone,
        "vidas" => 2,
        "roleta_usada" => 0,
        "cartas_usadas" => 0
      ]
    ]);
  } else {
    echo json_encode([
      "status" => "erro",
      "mensagem" => "Erro ao cadastrar: " . $stmt->error
    ]);
  }
}

$conn->close();
?>
