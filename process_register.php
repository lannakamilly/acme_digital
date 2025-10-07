<?php
session_start();
include("conexao.php");

$nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$senha = htmlspecialchars(trim($_POST['senha'] ?? ''));

if (empty($nome) || empty($email) || empty($senha)) {
    $_SESSION['msg'] = ['icon'=>'warning', 'title'=>'Campos vazios', 'text'=>'Preencha todos os campos!'];
    header("Location: cadastro.php");
    exit;
}

if (preg_match('/<|>|script|SELECT|INSERT|DELETE|UPDATE/i', $nome.$email.$senha)) {
    $_SESSION['msg'] = ['icon'=>'error', 'title'=>'Input inválido', 'text'=>'Entrada suspeita detectada!'];
    header("Location: cadastro.php");
    exit;
}

$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, MD5(?))");
$stmt->bind_param("sss", $nome, $email, $senha);

if ($stmt->execute()) {
    $_SESSION['msg'] = ['icon'=>'success', 'title'=>'Cadastro realizado!', 'text'=>'Agora você pode fazer login.'];
} else {
    $_SESSION['msg'] = ['icon'=>'error', 'title'=>'Erro', 'text'=>'E-mail já cadastrado ou falha no cadastro.'];
}

header("Location: cadastro.php");
