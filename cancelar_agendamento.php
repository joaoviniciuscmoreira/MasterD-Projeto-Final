<?php
session_start();
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "barbearia"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php"); 
    exit();
}

if (isset($_GET['id'])) {
    $agendamento_id = $_GET['id'];

    $delete_sql = "DELETE FROM agendamento WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $agendamento_id);
    
    if ($stmt->execute()) {
        header("Location: admin.php?message=Agendamento cancelado com sucesso.");
    } else {
        header("Location: admin.php?message=Erro ao cancelar o agendamento.");
    }
    
    $stmt->close();
} else {
    header("Location: admin.php?message=ID do agendamento não fornecido.");
}

$conn->close();
?>