<?php
session_start();
include("conexao.php");

// Evita XSS
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$senha = htmlspecialchars(trim($_POST['senha'] ?? ''));

if (empty($email) || empty($senha)) {
    $_SESSION['msg'] = ['icon'=>'warning', 'title'=>'Campos vazios', 'text'=>'Preencha todos os campos!'];
    header("Location: login.php");
    exit;
}

if (preg_match('/<|>|script|SELECT|INSERT|DELETE|UPDATE/i', $email . $senha)) {
    $_SESSION['msg'] = ['icon'=>'error', 'title'=>'Input inválido', 'text'=>'Entrada suspeita detectada!'];
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = MD5(?)");
$stmt->bind_param("ss", $email, $senha);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['msg'] = ['icon'=>'success', 'title'=>'Login bem-sucedido', 'text'=>'Bem-vindo de volta!'];
} else {
    $_SESSION['msg'] = ['icon'=>'error', 'title'=>'Falha no login', 'text'=>'Credenciais inválidas.'];
}

header("Location: login.php");
