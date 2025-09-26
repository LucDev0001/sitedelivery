<?php
session_start();
include '../admin/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
    header('Location: ../login_cliente.php');
    exit;
}

$cliente_id = intval($_SESSION['cliente_id']);

// Se receber um POST, deleta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Primeiro: excluir os pedidos relacionados
    $conn->query("DELETE FROM pedidos WHERE cliente_id = $cliente_id");

    // Segundo: excluir o cliente
    $conn->query("DELETE FROM clientes WHERE id = $cliente_id");

    // Limpar sessão
    session_destroy();

    // Retornar resposta JSON para o JS
    echo json_encode(['status' => 'ok']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Excluir Conta - Fome Burguer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-danger,
        .btn-secondary {
            width: 100%;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h3 class="text-danger">⚠️ Atenção!</h3>
        <p class="mt-3">Tem certeza que deseja <strong>excluir sua conta</strong>?<br>Esta ação é irreversível.</p>
        <form id="formExcluir">
            <button type="submit" class="btn btn-danger">Excluir minha conta</button>
            <a href="perfil.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <script>
        document.getElementById('formExcluir').addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Excluir conta?',
                text: "Você realmente deseja excluir sua conta? Esta ação não poderá ser desfeita!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('', {
                        method: 'POST'
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'ok') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Conta excluída!',
                                    text: 'Sua conta foi removida com sucesso.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                setTimeout(() => {
                                    window.location.href = '../index.php';
                                }, 2000);
                            } else {
                                Swal.fire('Erro', 'Não foi possível excluir sua conta. Tente novamente.', 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Erro', 'Erro de conexão ao excluir conta.', 'error');
                        });
                }
            });
        });
    </script>

</body>

</html>