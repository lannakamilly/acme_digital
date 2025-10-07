<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login - ACME Digital</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container">
  <h2>Login</h2>
  <form id="form-login" action="process_login.php" method="POST">
    <input type="email" id="email" name="email" placeholder="E-mail" required>
    <input type="password" id="senha" name="senha" placeholder="Senha" required>
    <button type="submit" id="btn-login">Entrar</button>
  </form>
  <div id="mensagem"></div>
  <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
</div>

<?php if (isset($_SESSION['msg'])): ?>
<script>
Swal.fire({
    icon: '<?php echo $_SESSION['msg']['icon']; ?>',
    title: '<?php echo $_SESSION['msg']['title']; ?>',
    text: '<?php echo $_SESSION['msg']['text']; ?>'
});
</script>
<?php unset($_SESSION['msg']); endif; ?>

</body>
</html>
