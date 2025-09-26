<?php
session_start();
include '../admin/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
  header('Location: ../login_cliente.php');
  exit;
}

$cliente_id = intval($_SESSION['cliente_id']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Meus Pedidos - Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
    }

    .pedido-card {
      background: #fff;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .badge-status {
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 0.8rem;
    }

    .status-pendente {
      background: #ffcc00;
      color: #333;
    }

    .status-aceito {
      background: #17a2b8;
      color: #fff;
    }

    .status-despachado {
      background: #007bff;
      color: #fff;
    }

    .status-entregue {
      background: #28a745;
      color: #fff;
    }

    .status-cancelado {
      background: #dc3545;
      color: #fff;
    }

    nav.navbar {
      background: #fff;
      box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>

<body>
  <div class="container py-3">
    <h4 class="text-center mb-4">📋 Meus Pedidos</h4>

    <div class="mb-3">
      <select id="filtroStatus" class="form-select">
        <option value="">Todos</option>
        <option value="pendente">Aguardando Confirmação</option>
        <option value="aceito">Pedido Confirmado</option>
        <option value="despachado">Saiu para Entrega</option>
        <option value="entregue">Entregues</option>
        <option value="cancelado">Cancelados</option>
      </select>
    </div>

    <div id="lista-pedidos"></div>

    <div id="nenhum-pedido" class="alert alert-info text-center" style="display:none;">
      Você ainda não fez nenhum pedido. 🍔
    </div>
  </div>

  <nav class="navbar fixed-bottom d-flex">
    <a href="../index.php" class="nav-link flex-fill text-center"><i class="fas fa-home"></i><br>Início</a>
    <a href="perfil.php" class="nav-link flex-fill text-center"><i class="fas fa-user"></i><br>Perfil</a>
  </nav>

  <script>
    let pedidosAntigos = {};

    function carregarPedidos() {
      const statusFiltro = $('#filtroStatus').val();

      $.getJSON('ajax_status_pedidos.php', function (pedidos) {
        const container = $('#lista-pedidos');
        container.empty();

        if (pedidos.length === 0) {
          $('#nenhum-pedido').show();
          return;
        }

        $('#nenhum-pedido').hide();

        let encontrados = 0;

        pedidos.forEach(p => {
          if (statusFiltro && p.status !== statusFiltro) return;

          encontrados++;

          let statusTexto = '';
          let statusClasse = '';

          switch (p.status) {
            case 'pendente': statusTexto = 'Aguardando Confirmação'; statusClasse = 'status-pendente'; break;
            case 'aceito': statusTexto = 'Pedido Confirmado'; statusClasse = 'status-aceito'; break;
            case 'despachado': statusTexto = 'Saiu para Entrega'; statusClasse = 'status-despachado'; break;
            case 'entregue': statusTexto = 'Entregue'; statusClasse = 'status-entregue'; break;
            case 'cancelado': statusTexto = 'Cancelado'; statusClasse = 'status-cancelado'; break;
          }

          const card = $(`
            <div class="pedido-card">
              <div class="d-flex justify-content-between align-items-center">
                <div><strong>#${p.id}</strong> | ${new Date(p.data_pedido).toLocaleString('pt-BR')}</div>
                <span class="badge badge-status ${statusClasse}">${statusTexto}</span>
              </div>
              <div class="mt-2">
                <small>${p.produtos.replace(/\n/g, '<br>')}</small>
              </div>
              <div class="text-end mt-2">
                <strong>Total: R$ ${parseFloat(p.total).toFixed(2).replace('.', ',')}</strong>
              </div>
            </div>
          `);

          if (p.status === 'despachado') {
            card.append(`
              <div class="text-center mt-2">
                <button class="btn btn-success btn-sm" onclick="confirmarEntrega(${p.id})">✅ Confirmar Entrega</button>
              </div>
            `);
          }

          container.append(card);

          // Detectar mudanças de status para alertar
          if (pedidosAntigos[p.id] && pedidosAntigos[p.id] !== p.status) {
            if (p.status === 'despachado') {
              Swal.fire({
                icon: 'info',
                title: '🚚 Seu pedido saiu para entrega!',
                text: 'Acompanhe a entrega. Logo ele chegará!',
                timer: 4000,
                timerProgressBar: true,
                confirmButtonText: 'Ok',
                confirmButtonColor: '#007bff'
              });
            } else if (p.status === 'entregue') {
              Swal.fire({
                icon: 'success',
                title: '🎉 Pedido entregue!',
                text: 'Obrigado pela preferência!',
                timer: 4000,
                timerProgressBar: true,
                confirmButtonText: 'Oba!',
                confirmButtonColor: '#28a745'
              });
            }
          }

          pedidosAntigos[p.id] = p.status;
        });

        if (encontrados === 0) {
          $('#nenhum-pedido').show();
        }
      });
    }

    function confirmarEntrega(id) {
      Swal.fire({
        title: 'Confirmar entrega?',
        text: "Você confirma que recebeu seu pedido?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sim, recebi!',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#28a745'
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('ajax_status_pedidos.php', { id: id, acao: 'confirmar_recebido' }, function (resposta) {
            if (resposta.trim() === 'ok') {
              Swal.fire({
                icon: 'success',
                title: '🎉 Entrega confirmada!',
                text: 'Obrigado por confirmar seu pedido!',
                timer: 3000,
                timerProgressBar: true,
                confirmButtonColor: '#28a745'
              });
              carregarPedidos(); // Atualiza a lista depois de confirmar
            } else {
              Swal.fire({
                icon: 'error',
                title: '❌ Erro!',
                text: 'Não foi possível confirmar a entrega. Tente novamente.',
                confirmButtonColor: '#d33'
              });
            }
          });
        }
      });
    }


    $(document).ready(() => {
      carregarPedidos();
      setInterval(carregarPedidos, 8000); // Atualiza automático
      $('#filtroStatus').on('change', carregarPedidos);
    });
  </script>

</body>

</html>