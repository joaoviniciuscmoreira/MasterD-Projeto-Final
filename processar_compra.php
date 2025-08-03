<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['produtos'])) {
        $produtos = json_decode($_POST['produtos'], true);
        
        $nome_utilizador = isset($_POST['nome_utilizador']) ? $_POST['nome_utilizador'] : '';
        $data_nascimento = isset($_POST['data_nascimento']) ? $_POST['data_nascimento'] : '';
        $morada = isset($_POST['morada']) ? $_POST['morada'] : '';

        $servername = "localhost";
        $username = "root"; 
        $password = ""; 
        $dbname = "barbearia"; 

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Conexão falhou: " . $conn->connect_error);
        }

        $total = 0;
        $disponivel = true; 

        foreach ($produtos as $item) {
            $productId = $item['id'];
            $quantity = $item['quantity'];

            $stmt = $conn->prepare("SELECT nome_produto, preco, quantidade FROM produto WHERE produtoID = ?");
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                if ($product['quantidade'] < $quantity) { 
                    $disponivel = false; 
                    break; 
                }
                $subtotal = $product['preco'] * $quantity;
                $total += $subtotal;
            }
        }

        if (!$disponivel) {
            echo "<h1>Erro: A quantidade solicitada excede a quantidade disponível para um ou mais produtos.</h1>";
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO encomenda (nome_utilizador, data_nascimento, morada, nome_produto, preco_total, data_encomenda) VALUES (?, ?, ?, ?, ?, NOW())");
        $nome_produtos = implode(", ", array_map(function($item) use ($conn) {
            $stmt = $conn->prepare("SELECT nome_produto FROM produto WHERE produtoID = ?");
            $stmt->bind_param("i", $item['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc()['nome_produto'];
        }, $produtos));

        $stmt->bind_param("ssssd", $nome_utilizador, $data_nascimento, $morada, $nome_produtos, $total);
        $stmt->execute();

        foreach ($produtos as $item) {
            $productId = $item['id'];
            $quantity = $item['quantity'];

            $stmt_update = $conn->prepare("UPDATE produto SET quantidade = quantidade - ? WHERE produtoID = ?");
            $stmt_update->bind_param("ii", $quantity, $productId);
            $stmt_update->execute();
            $stmt_update->close();
        }

        $mensagem_sucesso = "Compra realizada com sucesso! Valor Total: € " . number_format($total, 2, ',', '.');

        $stmt->close();
        $conn->close();
    } else {
        echo "<h1>Erro: Nenhum produto encontrado.</h1>";
    }
} else {
    echo "<h1>Erro: Método de requisição inválido.</h1>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Processar Compra - Barbearia Online</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background-color: #917758; 
            color: #fff; 
        }
        h1 {
            text-align: center;
        }
        .success-message {
            text-align: center;
            margin: 20px 0;
            font-size: 1.2em;
            color: #3c2915; 
        }
        .button {
            padding: 10px 15px;
            background-color: #f5eee6;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin: 0 auto; 
            width: 200px; 
            text-align: center; 
        }
        .button:hover {
            background-color: #3c2915;
        }
    </style>
</head>
<body>
    <?php if (isset($mensagem_sucesso)): ?>
        <div class="success-message">
            <h1><?php echo $mensagem_sucesso; ?></h1>
        </div>
    <?php endif; ?>

    <div class="button-container" style="text-align: center;">
        <button class="button" onclick="window.location.href='index_utilizador.php'">Voltar à Página Inicial</button>
    </div>
</body>
</html>
