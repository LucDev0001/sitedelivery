<?php
session_start();

$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

$usuarioCorreto = 'admin';
$senhaCorreta = 'fome123';

if ($usuario === $usuarioCorreto && $senha === $senhaCorreta) {
  $_SESSION['logado'] = true;
  header("Location: index.php");
} else {
  echo "<script>alert('Usuário ou senha incorretos'); window.location.href='login.php';</script>";
}
?>
