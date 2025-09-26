<?php
include 'conexao.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="relatorio_pedidos.csv"');

// Filtros iguais aos do relatorios.php
$ano = $_GET['ano'] ?? date('Y');
$mes = $_GET['mes'] ?? date('m');
$statusFiltro = $_GET['status'] ?? '';
$valorMin = $_GET['min'] ?? '';
$valorMax = $_GET['max'] ?? '';
$buscaNome = $_GET['cliente'] ?? '';

$filtro = "WHERE YEAR(data_pedido) = $ano AND MONTH(data_pedido) = $mes";
if ($statusFiltro) $filtro .= " AND status = '" . $conn->real_escape_string($statusFiltro) . "'";
if ($valorMin !== '') $filtro .= " AND total >= " . floatval($valorMin);
if ($valorMax !== '') $filtro .= " AND total <= " . floatval($valorMax);
if ($buscaNome !== '') $filtro .= " AND nome_cliente LIKE '%" . $conn->real_escape_string($buscaNome) . "%'";

$res = $conn->query("SELECT * FROM pedidos $filtro ORDER BY data_pedido DESC");

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Cliente', 'Status', 'Itens', 'Data', 'Total']);

while ($row = $res->fetch_assoc()) {
  fputcsv($out, [
    $row['id'],
    $row['nome_cliente'],
    $row['status'],
    $row['produtos'],
    date('d/m/Y H:i', strtotime($row['data_pedido'])),
    number_format($row['total'], 2, ',', '.')
  ]);
}

fclose($out);
exit;
