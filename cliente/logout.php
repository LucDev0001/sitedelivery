<?php
session_start();
$_SESSION['carrinho'] = [];
session_destroy();
echo "<script>
  localStorage.removeItem('carrinho');
  window.location.href = '../index.php';
</script>";
exit;
