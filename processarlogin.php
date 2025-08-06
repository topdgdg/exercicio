<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_digitado = $_POST['nome'];
    $cpf_digitado = $_POST['cpf'];
    $email_digitado = $_POST['email'];
    $senha_digitada = $_POST['sword'];
    $cep_digitado = $_POST['cep'];
    $escolaridade = $_POST['escola'];

    $_SESSION['usuario_logado'] = [
        'nome' => $usuario_digitado,
        'cpf' => $cpf_digitado,
        'email' => $email_digitado,
        'senha' => $senha_digitada,
        'cep' => $cep_digitado,
        'escolaridade' => $escolaridade
    ];

    header('Location: dash.php');
    exit();
} else {
    header('Location: bootstrap.html?erro=1');
    exit();
}
