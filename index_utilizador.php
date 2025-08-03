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

$stmt = $conn->prepare("SELECT nome_utilizador FROM utilizadores WHERE id = ?");
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$stmt->bind_result($nome_utilizador);
$stmt->fetch();
$stmt->close();

$sql = "SELECT * FROM produto"; 
$result = $conn->query($sql);
$produtos = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Barbearia Online</title>
    <style>
        :root {
            --color-primary: #917758;
            --color-secondary: #3c2915;
            --color-primary-light: #f5eee6;
            --color-white: #ffffff;
            --color-gray: #f8f8f8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-primary);
            color: black;
        }

        .menu {
            background-color: var(--color-secondary);
            overflow: hidden;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .menu a {
            float: left;
            display: block;
            color: var(--color-white);
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-weight: bold;
        }

        .menu a:hover {
            background-color: var(--color-primary);
            color: var(--color-white);
        }

        #total {
            position: fixed;
            top: 50px; 
            right: 20px;
            font-weight: bold;
            font-size: 18px;
            color: black;
            background-color: var(--color-gray);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .category {
            margin-top: 80px; 
            text-align: center;
        }

        .product {
            border: 1px solid var(--color-primary);
            padding: 35px;
            margin: 10px;
            display: inline-block;
            width: 300px;
            text-align: center;
            background-color: var(--color-white);
            border-radius: 10px; 
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s; 
        }

        .product:hover {
            transform: scale(1.05); 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); 
        }

        .product h2 {
            margin-bottom: 10px;
            color: var(--color-primary);
        }

        button {
            background-color: var(--color-primary);
            color: black;
            border: none;
            padding: 10px 15px;
            margin: 2px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s; 
        }

        button:hover {
            background-color: var(--color-secondary); 
        }

        button:active {
            transform: scale(0.95); 
        }

        .button-compra {
            background-color: var(--color-primary-light);
            color: black;
        }

        .button-compra:hover {
            background-color: var(--color-secondary);
        }

        input[type="number"] {
            width: 50px;
            text-align: center;
            margin: 0 10px;
            border: 1px solid var(--color-primary);
            border-radius: 5px;
            font-size: 16px;
        }
    </style>
    <script>
        function updateQuantity(productId, increment) {
            const quantityInput = document.getElementById(`quantity-${productId}`);
            let currentQuantity = parseInt(quantityInput.value);
            currentQuantity += increment;
            if (currentQuantity < 0) currentQuantity = 0; 
            quantityInput.value = currentQuantity;
            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            const products = document.querySelectorAll('.product');
            products.forEach(product => {
                const price = parseFloat(product.dataset.price);
                const quantity = parseInt(product.querySelector('.quantity').value);
                total += price * quantity;
            });
            document.getElementById('total').innerText = `Total: € ${total.toFixed(2)}`;
        }

        function addToCart() {
            const cartItems = [];
            const products = document.querySelectorAll('.product');
            let validPurchase = true; 
            let message = ""; 

            products.forEach(product => {
                const productId = product.dataset.id;
                const quantity = parseInt(product.querySelector('.quantity').value);
                const availableQuantity = parseInt(product.querySelector('.available-quantity').innerText);

                if (quantity > availableQuantity) {
                    validPurchase = false;
                    message += `A quantidade de ${product.querySelector('h3').innerText} excede a quantidade disponível. \n`;
                }
                if (availableQuantity === 0 && quantity > 0) {
                    validPurchase = false;
                    message += `O produto ${product.querySelector('h3').innerText} está fora de estoque. \n`;
                }

                if (quantity > 0) {
                    cartItems.push({ id: productId, quantity: quantity });
                }
            });

            if (!validPurchase) {
                alert(message);
                return; 
            }

            if (cartItems.length > 0) {
                window.location.href = `checkout.php?produtos=${encodeURIComponent(JSON.stringify(cartItems))}`;
            } else {
                alert("Por favor, selecione pelo menos um produto.");
            }
        }
    </script>
</head>
<body>
    <div class="menu">
        <a href="index_utilizador.php">Início</a>
        <a href="historico_encomendas.php">Histórico de Encomendas</a>
        <a href="logout.php" style="float: right;">Logout</a> 
    </div>

    <div id="total">Total: € 0.00</div>

    <h1 style="margin-top: 80px;">Bem-vindo, <?php echo htmlspecialchars($nome_utilizador); ?>!</h1> 

    <div class="category" id="produtos">
        <h2>Produtos Disponíveis</h2>
        <?php foreach ($produtos as $produto): ?>
            <div class="product" data-id="<?php echo $produto['produtoID']; ?>" data-price="<?php echo $produto['preco']; ?>">
                <h3><?php echo htmlspecialchars($produto['nome_produto']); ?></h3>
                <p>Preço: € <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                <p>Quantidade disponível: <span class="available-quantity"><?php echo $produto['quantidade']; ?></span></p>
                <button onclick="updateQuantity(<?php echo $produto['produtoID']; ?>, -1)">-</button>
                <input type="number" id="quantity-<?php echo $produto['produtoID']; ?>" class="quantity" value="0" readonly>
                <button onclick="updateQuantity(<?php echo $produto['produtoID']; ?>, 1)">+</button>
            </div>
        <?php endforeach; ?>
    </div>

    <button class="button-compra" onclick="addToCart()">Concluir Compra</button>

</body>
</html>

<?php
$conn->close();
?>