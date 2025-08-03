<?php
session_start(); 

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php"); 
    exit();
}

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "barbearia"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Obter o nome do utilizador
$stmt = $conn->prepare("SELECT nome_utilizador FROM utilizadores WHERE id = ?");
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$stmt->bind_result($nome_utilizador);
$stmt->fetch();
$stmt->close();

// Obter as encomendas do utilizador
$sql_encomendas = "
    SELECT nome_produto, preco_total, data_encomenda 
    FROM encomenda 
    WHERE nome_utilizador = ?";
$stmt = $conn->prepare($sql_encomendas);
$stmt->bind_param("s", $nome_utilizador); 
$stmt->execute();
$result_encomendas = $stmt->get_result();
$encomendas = [];
if ($result_encomendas->num_rows > 0) {
    while($row = $result_encomendas->fetch_assoc()) {
        $encomendas[] = $row;
    }
} else {
    echo "Nenhuma encomenda encontrada.<br>";
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Encomendas</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            color: black;
        }

        .menu {
            background-color: #3c2915;
            overflow: hidden;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .menu a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-weight: bold;
        }

        .menu a:hover {
            background-color: #917758;
            color: white;
        }

        .historico-encomendas {
            margin-top: 80px; 
            text-align: center;
        }

        .historico-encomendas table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .historico-encomendas th, .historico-encomendas td {
            border: 1px solid #917758;
            padding: 10px;
            text-align: center;
        }

        .historico-encomendas th {
            background-color: #917758;
            color: white;
        }
    </style>
</head>
<body>
    <div class="menu">
        <a href="index_utilizador.php">Início</a>
        <a href="historico_encomendas.php">Histórico de Encomendas</a>
        <a href="logout.php" style="float: right;">Logout</a> 
    </div>

    <div class="historico-encomendas">
        <?php if (count($encomendas) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nome do Produto</th>
                        <th>Preço Total</th>
                        <th>Data da Encomenda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($encomendas as $encomenda): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($encomenda['nome_produto']); ?></td>
                            <td><?php echo number_format($encomenda['preco_total'], 2, ',', '.'); ?> €</td>
                            <td><?php echo htmlspecialchars(date("d/m/Y H:i:s", strtotime($encomenda['data_encomenda']))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhuma encomenda encontrada.</p>
        <?php endif; ?>
    </div>

</body>
</html>

<?php
$conn->close();
?>