<?php
session_start();

// Verifica se o usuário está autenticado
if (!isset($_SESSION['telefone'])) {
    echo json_encode(["erro" => "Usuário não autenticado"]);
    exit;
}

$telefone = $_SESSION['telefone'];

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'promocao_db'; // banco de dados

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Prepara a consulta SQL para buscar os prêmios do usuário autenticado
$stmt = $conn->prepare("SELECT premio FROM premios_usuarios WHERE telefone = ?");
$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();

$premios = [];
while ($row = $result->fetch_assoc()) {
    $premios[] = $row;
}

// Retorna os prêmios em formato JSON
echo json_encode($premios);

$conn->close();
?>
