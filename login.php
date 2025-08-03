<?php
session_start(); 

if (isset($_SESSION['usuario_id'])) {
    header("Location: index_utilizador.php"); 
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_utilizador = htmlspecialchars(trim($_POST['nome_utilizador']));
    $senha = htmlspecialchars(trim($_POST['senha']));

    $stmt = $conn->prepare("SELECT id, senha FROM utilizadores WHERE nome_utilizador = ?");
    $stmt->bind_param("s", $nome_utilizador);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $senha_hash);
        $stmt->fetch();
        // Verifica a senha usando password_verify
        if (password_verify($senha, $senha_hash)) {
            $_SESSION['usuario_id'] = $id; 
            header("Location: index_utilizador.php"); 
            exit();
        } else {
            $error_message = "Nome de usuário ou senha incorretos.";
        }
    } else {
        $error_message = "Nome de usuário ou senha incorretos.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Barbearia</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 50px;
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
        .error {
            color: red;
            text-align: center; 
        }
    </style>
</head>
<body>
    <h2>Login do Usuário</h2>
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
    <?php if (isset($error_message)) echo "<p class='error'>$error_message</p>"; ?>

    <p style="text-align: center;">Ainda não tem uma conta? <a href="register.php" style="color:  #3c2915;">Registe-se aqui</a>.</p>
</body>
</html>