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

if (isset($_POST['encomenda_id'])) {
    $encomenda_id = $_POST['encomenda_id'];

    $delete_sql = "DELETE FROM encomenda WHERE encomendaID = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $encomenda_id);
    
    if ($stmt->execute()) {
        header("Location: admin.php?message=Encomenda excluída com sucesso.");
    } else {
        header("Location: admin.php?message=Erro ao excluir a encomenda.");
    }
    
    $stmt->close();
} else {
    header("Location: admin.php?message=ID da encomenda não fornecido.");
}

$conn->close();
?>