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

    $stmt = $conn->prepare("SELECT * FROM produto WHERE produtoID = ?");
    $stmt->bind_param("i", $produtoID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $produto = $result->fetch_assoc();
    } else {
        echo "<h1>Produto não encontrado.</h1>";
        exit();
    }
} else {
    echo "<h1>ID do produto não especificado.</h1>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_produto = htmlspecialchars(trim($_POST['nome_produto']));
    $preco = floatval($_POST['preco']);
    $quantidade = intval($_POST['quantidade']);

    $stmt = $conn->prepare("UPDATE produto SET nome_produto = ?, preco = ?, quantidade = ? WHERE produtoID = ?");
    $stmt->bind_param("sdii", $nome_produto, $preco, $quantidade, $produtoID);

    if ($stmt->execute()) {
        echo "<h1>Produto atualizado com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao atualizar o produto: " . $stmt->error . "</h1>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background-color: #917758; 
            color: #fff; 
        }
        h2 {
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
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
    <h2>Editar Produto</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nome_produto">Nome do Produto:</label>
            <input type="text" id="nome_produto" name="nome_produto" value="<?php echo htmlspecialchars($produto['nome_produto']); ?>" required>
        </div>
        <div class="form-group">
            <label for="preco">Preço:</label>
            <input type="number" id="preco" name="preco" step="0.01" value="<?php echo htmlspecialchars($produto['preco']); ?>" required>
        </div>
        <div class="form-group">
        <label for="quantidade">Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" value="<?php echo htmlspecialchars($produto['quantidade']); ?>" required>
        </div>
        <button type="submit" class="button">Salvar Alterações</button>
    </form>

    <br>
    <a href="admin.php" class="button">Voltar à Página de Administração</a>
</body>
</html>

<?php
$conn->close();
?>