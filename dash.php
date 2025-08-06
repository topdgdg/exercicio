<?php
session_start();

if (isset($_SESSION['usuario_logado'])) {
    $usuario = $_SESSION['usuario_logado'];
    echo "<h2>Dados do Usuário</h2>";
    echo "Nome: " . htmlspecialchars($usuario['nome']) . "<br>";
    echo "CPF: " . htmlspecialchars($usuario['cpf']) . "<br>";
    echo "Email: " . htmlspecialchars($usuario['email']) . "<br>";
    echo "Senha: " . htmlspecialchars($usuario['senha']) . "<br>";
    echo "CEP: " . htmlspecialchars($usuario['cep']) . "<br>";
    echo "Escolaridade: " . htmlspecialchars($usuario['escolaridade']) . "<br>";
} else {
    echo "Usuário não logado.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #7cb36cff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            color: #28a745;
        }
        p {
            color: #555;
            font-size: 1.1em;
        }
        .botao-sair {
            background-color: #dc3545;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            curser: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .botao-sair:hover { 
            background-color: #c02345;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bem-vindo</h2>
        <p>Esta é a sua área restrita!</p>
        <a href="out.php" class="botao-sair">Sair</a>
    </div>

</body>
</html>