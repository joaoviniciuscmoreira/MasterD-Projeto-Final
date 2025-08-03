<?php
session_start(); 

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "barbearia"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Conexão falhou: ' . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = isset($_POST['nome']) ? $_POST['nome'] : null;
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $telefone = isset($_POST['telemovel']) ? $_POST['telemovel'] : null;
    $tipo_servico = isset($_POST['tipo_servico']) ? $_POST['tipo_servico'] : null;
    $mensagem = isset($_POST['mensagem']) ? $_POST['mensagem'] : null;

    if (empty($nome) || empty($email) || empty($telefone) || empty($tipo_servico)) {
        echo json_encode(['success' => false, 'message' => 'Por favor, preencha todos os campos obrigatórios.']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO agendamento (nome, email, telemovel, tipo_servico, mensagem) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nome, $email, $telefone, $tipo_servico, $mensagem);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Agendamento realizado com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Método de requisição inválido.']);
}
?>