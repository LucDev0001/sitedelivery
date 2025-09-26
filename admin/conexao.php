<?php
$host = 'localhost';
$usuario = 'luci6908_user';
$senha = 'Severino2018';
$banco = 'luci6908_fome';

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
  die('Erro na conex達o com o banco de dados: ' . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
