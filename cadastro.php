<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro - ACME Digital</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container">
  <h2>Cadastro</h2>
  <form id="form-cadastro" action="process_register.php" method="POST">
    <input type="text" id="nome" name="nome" placeholder="Nome completo" required>
    <input type="email" id="email" name="email" placeholder="E-mail" required>
    <input type="password" id="senha" name="senha" placeholder="Senha" required>
    <button type="submit" id="btn-cadastro">Cadastrar</button>
  </form>
  <div id="mensagem"></div>
  <p>Já tem conta? <a href="login.php">Entrar</a></p>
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
