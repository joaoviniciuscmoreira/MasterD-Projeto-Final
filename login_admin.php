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

$usuario = 'joao';
$senha_hash = password_hash('joao1234', PASSWORD_BCRYPT);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_utilizador = htmlspecialchars(trim($_POST['nome_utilizador']));
    $senha = htmlspecialchars(trim($_POST['senha']));

    if ($nome_utilizador === $usuario) {
        if (password_verify($senha, $senha_hash)) {
            $_SESSION['admin_logged_in'] = true; 
            header("Location: admin.php"); 
            exit();
        } else {
            $error_message = "Nome de usuário ou senha incorretos.";
        }
    } else {
        $error_message = "Nome de usuário ou senha incorretos.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barbearia</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 50px;
            background-color: #917758;
            color: #f5eee6;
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
            padding: 15px 20px; 
            background-color: #f5eee6;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: auto; 
        }
        .button:hover {
            background-color: #3c2915;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Login do Administrador</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nome_utilizador">Nome de Usuário:</label>
            <input type="text" id="nome_utilizador" name="nome_utilizador" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>
        <button type="submit" class="button">Entrar</button>
    </form>
    <?php if (!empty($error_message)): ?>
        <p class='error'><?= $error_message ?></p>
    <?php endif; ?>
</body>
</html>