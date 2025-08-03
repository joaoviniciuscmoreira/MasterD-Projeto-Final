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

$error = '';
$success_message = ''; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_utilizador = htmlspecialchars(trim($_POST['nome_utilizador']));
    $senha = htmlspecialchars(trim($_POST['senha']));
    $senha_confirmacao = htmlspecialchars(trim($_POST['senha_confirmacao']));

    if ($senha !== $senha_confirmacao) {
        $error = "As senhas não coincidem.";
    } else {
        // Hash da senha
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("SELECT id FROM utilizadores WHERE nome_utilizador = ?");
        $stmt->bind_param("s", $nome_utilizador);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Nome de utilizador já existe.";
        } else {
            $stmt = $conn->prepare("INSERT INTO utilizadores (nome_utilizador, senha) VALUES (?, ?)");
            $stmt->bind_param("ss", $nome_utilizador, $senha_hash);
            if ($stmt->execute()) {
                $success_message = "Parabéns! Você foi registrado com sucesso. Agora, faça login.";
            } else {
                $error = "Erro ao registrar o usuário.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Registro - Barbearia Online</title>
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
        .error {
            color: red;
            text-align: center; 
        }
        .success {
            color: green;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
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
    <h2>Registe-se aqui</h2>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <p class="success"><?php echo $success_message; ?></p>
    <?php endif; ?>
    <form action="register.php" method="POST">
        <div class="form-group">
            <label for="nome_utilizador">Nome de Utilizador:</label>
            <input type="text" name="nome_utilizador" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" name="senha" required>
        </div>
        <div class="form-group">
            <label for="senha_confirmacao">Confirmar Senha:</label>
            <input type="password" name="senha_confirmacao" required>
        </div>
        <button type="submit" class="button">Registrar</button>
    </form>
    <br>
   
    <p style="text-align: center;">Já tem uma conta? <a href="login.php" style="color: #3c2915;">Faça login aqui</a>.</p> 
</body>
</html>

<?php
$conn->close();
?>