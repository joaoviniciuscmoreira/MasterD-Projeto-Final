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

if (!isset($_SESSION['usuario_id'])) {
    echo "<h1>Você precisa estar logado para ver seu histórico de compras.</h1>";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "
    SELECT e.encomendaID, e.nome_utilizador, e.data_nascimento, e.morada, 
           e.nome_produto, e.quantidade, e.preco_total, e.data_encomenda 
    FROM encomenda e 
    WHERE e.usuario_id = ?
    ORDER BY e.data_encomenda DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Compras</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 15px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .button {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>Histórico de Compras</h1>
    <table>
        <tr>
            <th>ID da Encomenda</th>
            <th>Nome do Utilizador</th>
            <th>Data de Nascimento</th>
            <th>Morada</th>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço Total</th>
            <th>Data da Encomenda</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['encomendaID']); ?></td>
                    <td><?php echo htmlspecialchars($row['nome_utilizador']); ?></td>
                    <td><?php echo htmlspecialchars(date("d/m/Y", strtotime($row['data_nascimento']))); ?></td>
                    <td><?php echo htmlspecialchars($row['morada']); ?></td>
                    <td><?php echo htmlspecialchars($row['nome_produto']); ?></td>
                    <td><?php echo htmlspecialchars($row['quantidade']); ?></td>
                    <td><?php echo number_format($row['preco_total'], 2, ',', '.'); ?> € </td>
                    <td><?php echo htmlspecialchars(date("d/m/Y H:i:s", strtotime($row['data_encomenda']))); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">Nenhuma compra encontrada.</td>
            </tr>
        <?php endif; ?>
    </table>

    <button class="button" onclick="window.location.href='index.php'">Voltar à Página Inicial</button>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>