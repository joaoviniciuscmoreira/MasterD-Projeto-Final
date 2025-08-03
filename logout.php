<?php
session_start(); 

$_SESSION = array(); 

session_destroy(); 

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Logout - Barbearia Online</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 20px;
            background-color: #917758; 
            color: #fff; 
            text-align: center; 
        }
        h1 {
            margin-top: 50px; 
        }
        .message {
            font-size: 1.2em;
            margin: 20px 0; 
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
            margin-top: 20px; 
        }
        .button:hover {
            background-color: #3c2915;
        }
    </style>
</head>
<body>
    <h1>Logout Realizado</h1>
    <div class="message">
        Você foi desconectado com sucesso.
    </div>
   
</body>
</html>