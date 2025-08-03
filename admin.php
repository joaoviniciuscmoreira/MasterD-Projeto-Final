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

$feedback_message = "";

$sql_encomendas = "
    SELECT e.*, p.quantidade AS quantidade_disponivel 
    FROM encomenda e 
    LEFT JOIN produto p ON e.nome_produto = p.nome_produto"; 

$result_encomendas = $conn->query($sql_encomendas);

$sql_produtos = "SELECT * FROM produto"; 
$result_produtos = $conn->query($sql_produtos);

$sql_agendamentos = "SELECT * FROM agendamento"; 
$result_agendamentos = $conn->query($sql_agendamentos);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_encomenda_id'])) {
    $encomenda_id = $_POST['delete_encomenda_id'];
    
    $delete_sql = "DELETE FROM encomenda WHERE encomendaID = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $encomenda_id);
    
    if ($stmt->execute()) {
        $feedback_message = "Encomenda excluída com sucesso.";
    } else {
        $feedback_message = "Erro ao excluir a encomenda.";
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Administração - Barbearia Online</title> 
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background-color: #917758; 
            color: #f5eee6; 
        }
        h1, h2 {
            text-align: center;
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
            background-color: #f5eee6;
            color: black; 
        }
        .button {
            padding: 5px 10px;
            margin: 2px;
            background-color: #f5eee6;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none; 
        }
        .button:hover {
            background-color: #3c2915; 
        }
        .error {
            color: red;
            text-align: center;
        }
        .success {
            color: green;
            text-align: center;
        }

        .button-container {
            display: flex;
            justify-content: space-between; 
            flex-wrap: wrap; 
        }
        @media (max-width: 600px) {
            .button-container {
                flex-direction: column; 
            }
            .button {
                width: 80%; 
                margin: 3px 0; 
            }
        }
    </style>
</head>
<body>
    <h1>Bem-vindo, Administrador!</h1>

    <?php if ($feedback_message): ?>
        <div class="success"><?php echo htmlspecialchars($feedback_message); ?></div>
    <?php endif; ?>

    <h2>Encomendas</h2>
    <table>
        <tr>
            <th>ID da Encomenda</th>
            <th>Nome do Cliente</th>
            <th>Data de Nascimento</th>
            <th>Morada</th>
            <th>Produto</th>
            <th>Preço Total</th>
            <th>Data da Encomenda</th>
            <th>Ações</th>
        </tr>
        <?php if ($result_encomendas->num_rows > 0): ?>
            <?php while($row = $result_encomendas->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['encomendaID']); ?></td>
                    <td><?php echo htmlspecialchars($row['nome_utilizador']); ?></td>
                    <td><?php echo htmlspecialchars(date("d/m/Y", strtotime($row['data_nascimento']))); ?></td>
                    <td><?php echo htmlspecialchars($row['morada']); ?></td>
                    <td><?php echo htmlspecialchars($row['nome_produto']); ?></td>
                    <td><?php echo number_format($row['preco_total'], 2, ',', '.'); ?> €</td>
                    <td><?php echo htmlspecialchars(date("d/m/Y H:i:s", strtotime($row['data_encomenda']))); ?></td>
                    <td>
                        <form action="excluir_encomenda.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta encomenda?');">
                            <input type="hidden" name="encomenda_id" value="<?php echo $row['encomendaID']; ?>">
                            <button type="submit" class="button">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">Nenhuma encomenda encontrada.</td></tr>
        <?php endif; ?>
    </table>

    <h2>Lista de Produtos</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome do Produto</th>
            <th>Preço</th>
            <th>Quantidade Disponível</th>
            <th>Ações</th>
        </tr>
        <?php if ($result_produtos->num_rows > 0): ?>
            <?php while($row = $result_produtos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['produtoID']); ?></td>
                    <td><?php echo htmlspecialchars($row['nome_produto']); ?></td>
                    <td>€ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($row['quantidade']); ?></td>
                    <td>
                        <div class="button-container">
                            <a href="editar_produto.php?id=<?php echo $row['produtoID']; ?>" class="button">Editar</a>
                            <a href="excluir_produto.php?id=<?php echo $row['produtoID']; ?>" class="button" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">Nenhum produto encontrado.</td></tr>
        <?php endif; ?>
    </table>

    <a href="adicionar_produto.php" class="button">Adicionar Produto</a> 

    <h2>Histórico de Agendamentos</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Telemóvel</th>
        <th>Tipo de Serviço</th>
        <th>Mensagem</th>
        <th>Data do Agendamento</th>
        <th>Ações</th>
    </tr>
    <?php if ($result_agendamentos->num_rows > 0): ?>
        <?php while($row = $result_agendamentos->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['nome']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['telemovel']); ?></td>
                <td><?php echo htmlspecialchars($row['tipo_servico']); ?></td>
                <td><?php echo htmlspecialchars($row['mensagem']); ?></td>
                <td><?php echo htmlspecialchars(date("d/m/Y H:i:s", strtotime($row['data_agendamento']))); ?></td>
                <td>
                    <a href="cancelar_agendamento.php?id=<?php echo $row['id']; ?>" class="button" onclick="return confirm('Tem certeza que deseja cancelar este agendamento?');">Cancelar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="8">Nenhum agendamento encontrado.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>

<?php
$conn->close();
?>