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

if (isset($_GET['id'])) {
    $produtoID = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM produto WHERE produtoID = ?");
    $stmt->bind_param("i", $produtoID);

    if ($stmt->execute()) {
        $mensagem = "Produto excluído com sucesso!";
    } else {
        $mensagem = "Erro ao excluir o produto: " . $stmt->error;
    }

    $stmt->close();
} else {
    $mensagem = "ID do produto não especificado.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Excluir Produto</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background-color: #917758; 
            color: #fff; 
            text-align: center; 
        }
        h1 {
            margin-bottom: 20px;
        }
        .button {
            padding: 10px 15px;
            background-color: #f5eee6;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none; 
            display: inline-block; 
            margin-top: 10px; 
        }
        .button:hover {
            background-color: #3c2915;
        }
    </style>
</head>
<body>
    <h1><?php echo $mensagem; ?></h1>
    <a href="admin.php" class="button">Voltar à Página de Administração</a>
</body>
</html>