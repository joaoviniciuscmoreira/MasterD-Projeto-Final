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

if (isset($_GET['produtos'])) {
    $produtos = json_decode(urldecode($_GET['produtos']), true);
    $total = 0;
    $produtos_sem_estoque = []; 
} else {
    echo "<h1>Erro: Nenhum produto encontrado.</h1>";
    exit;
}

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_logado = $_SESSION['usuario_id']; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Barbearia Online</title>
    <style>
          body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background-color: #917758;  
            color: #fff; 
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
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #333; 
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
            transition: background-color 0.3s; 
        }
        .button:hover {
            background-color: #3c2915;
        }
        .error {
            color: red;
            text-align: center; 
        }
        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px; 
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); 
        }
        .total {
            text-align: left; 
            margin-bottom: 20px; 
        }
        .back-button {
            text-align: right; 
            margin-top: 20px; 
        }
    </style>
    <script>
        function validateForm() {
            const nome = document.getElementById('nome').value;
            const dataNascimento = document.getElementById('data_nascimento').value;
            const morada = document.getElementById('morada').value;
            const errorMessage = document.getElementById('error-message');
            errorMessage.innerText = '';

            if (!nome || !dataNascimento || !morada) {
                errorMessage.innerText = 'Todos os campos devem ser preenchidos.';
                return false;
            }

            const birthDate = new Date(dataNascimento);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            if (age < 18) {
                errorMessage.innerText = 'Você deve ter pelo menos 18 anos.';
                return false; 
            }

            return true; 
        }
    </script>
</head>
<body>

    <h1>Resumo da Compra</h1>
    
    <table>
        <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço</th>
        </tr>
        <?php foreach ($produtos as $item): ?>
            <?php
            $productId = $item['id'];
            $quantity = $item['quantity'];

            $stmt = $conn->prepare("SELECT nome_produto, preco, quantidade FROM produto WHERE produtoID = ?");
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                if ($product['quantidade'] == 0) {
                    $produtos_sem_estoque[] = htmlspecialchars($product['nome_produto']);
                } else {
                    if ($quantity > 0) {
                        if ($product['quantidade'] < $quantity) {
                            echo "<tr class='error'><td>" . htmlspecialchars($product['nome_produto']) . "</td><td>" . htmlspecialchars($quantity) . "</td><td>Indisponível</td></tr>";
                        } else {
                            $subtotal = $product['preco'] * $quantity;
                            $total += $subtotal;
                            echo "<tr><td>" . htmlspecialchars($product['nome_produto']) . "</td><td>" . htmlspecialchars($quantity) . "</td><td>€ " . number_format($subtotal, 2, ',', '.') . "</td></tr>";
                        }
                    }
                }
            } else {
                echo "<tr class='error'><td colspan='3'>Produto não encontrado.</td></tr>";
            }
            ?>
        <?php endforeach; ?>
    </table>

    <h2 class= "total">Valor Total: € <?php echo number_format($total, 2, ',', '.'); ?></h2>

    <?php if (!empty($produtos_sem_estoque)): ?>
        <p class="error">Os seguintes produtos estão sem estoque: <?php echo implode(", ", $produtos_sem_estoque); ?></p>
    <?php endif; ?>

    <h2>Enviar Encomenda</h2>
    <div id="error-message" class="error"></div>
    
    <form action="processar_compra.php" method="POST" onsubmit="return validateForm();">
        <input type="hidden" name="produtos" value="<?php echo htmlspecialchars(json_encode($produtos)); ?>">
        Nome: <input type="text" id="nome" name="nome_utilizador" required><br>
        Data de Nascimento: <input type="date" id="data_nascimento" name="data_nascimento" required><br>
        Morada: <input type="text" id="morada" name="morada" required><br>
        <button type="submit" class="button">Concluir Transação</button>
    </form>

    <br>
    <div class="back-button">
        <button class="button" onclick="window.location.href='index_utilizador.php'">Voltar à Página Inicial</button>
    </div>
</body>
</html>

<?php
$conn->close();
?>