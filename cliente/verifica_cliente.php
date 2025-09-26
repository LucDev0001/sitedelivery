<?php // cliente/verifica_cliente.php
if (!isset($_SESSION['cliente_id'])) {
    header('Location: ../login_cliente.php');
    exit;
}