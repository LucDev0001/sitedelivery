<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Painel de Pedidos | Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #fafafa;
      font-family: Arial, sans-serif;
    }

    .pedido-card {
      background: white;
      border: 1px solid #eaeaea;
      border-radius: 15px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
      padding: 20px;
      transition: all 0.3s ease;
    }

    .pedido-card:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    #toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: black;
      color: white;
      padding: 15px 20px;
      border-radius: 10px;
      font-weight: bold;
      display: none;
      z-index: 9999;
    }

    .btn-som {
      position: fixed;
      top: 15px;
      right: 15px;
      z-index: 10000;
      background: #ffc107;
      border: none;
      padding: 10px;
      border-radius: 50%;
      font-size: 18px;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .btn-som:hover {
      background: #e0a800;
    }
  </style>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

  <div class="container py-4">
    <a href="index.php" class="btn btn-outline-danger mb-3">&larr; Voltar para o Painel</a>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="text-danger">Pedidos Recebidos (<span id="contador-pedidos">0</span>)</h2>
      <select id="filtroStatus" class="form-select w-auto">
        <option value="">Todos</option>
        <option value="pendente">Pendentes</option>
        <option value="aceito">Aceitos</option>
        <option value="despachado">Despachados</option>
        <option value="entregue">Entregues</option>
        <option value="cancelado">Cancelados</option>
      </select>
    </div>

    <div id="lista-pedidos"></div>
    <div id="toast">Novo pedido recebido!</div>
  </div>

  <button class="btn-som" onclick="ativarSom()"><i class="bi bi-volume-up-fill"></i></button>
  <audio id="somNotificacao" src="audios/alerta.mp3" preload="auto"></audio>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    let totalPedidosAnterior = 0;
    let entregasConfirmadas = [];

    const audio = document.getElementById("somNotificacao");

    function ativarSom() {
      audio.play().then(() => {
        audio.pause();
        audio.currentTime = 0;
        alert('Som ativado!');
      }).catch(() => { });
    }

    function carregarPedidos() {
      const status = $('#filtroStatus').val();

      $.ajax({
        url: 'ajax_pedidos.php',
        method: 'GET',
        data: { status: status },
        success: function (resposta) {
          $('#lista-pedidos').html(resposta);

          const totalAtual = (resposta.match(/pedido-card/g) || []).length;

          if (totalAtual > totalPedidosAnterior) {
            audio.currentTime = 0;
            audio.play().catch(() => { });
            $('#toast').fadeIn(300).delay(3000).fadeOut(300);
          }
          $('#contador-pedidos').text(totalAtual);
          totalPedidosAnterior = totalAtual;
        }
      });

      $.ajax({
        url: 'ajax_confirmacoes.php',
        method: 'GET',
        success: function (entregas) {
          entregas.forEach(entrega => {
            if (!entregasConfirmadas.includes(entrega.id)) {
              Swal.fire({
                icon: 'success',
                title: '📦 Entrega confirmada!',
                html: `<b>${entrega.nome_cliente}</b> confirmou a entrega do pedido <b>#${entrega.id}</b>!`,
                confirmButtonColor: '#28a745',
                timer: 4000,
                timerProgressBar: true
              });
              entregasConfirmadas.push(entrega.id);
            }
          });
        }
      });
    }

    function atualizarStatus(id, acao) {
      $.post('ajax_pedidos.php', { id: id, acao: acao }, function () {
        carregarPedidos();
      });
    }

    function imprimirPedido(id) {
      const pedido = document.getElementById('pedido-' + id);
      if (!pedido) return;

      const nomeCliente = pedido.querySelector('.nome-cliente')?.innerText || 'Cliente';
      const endereco = pedido.querySelector('.endereco')?.innerText || 'Endereço não informado';
      const pagamento = pedido.querySelector('.forma-pagamento')?.innerText || 'Forma de pagamento';
      const total = pedido.querySelector('.valor-total')?.innerText || 'Total';

      let itensHTML = '';
      const itens = pedido.querySelectorAll('.item-pedido');
      if (itens.length === 0) {
        itensHTML = '<div>Nenhum item encontrado.</div>';
      } else {
        itens.forEach(item => {
          const qtdNome = item.querySelector('.quantidade-nome')?.innerText || '';
          const obs = item.querySelector('.observacao')?.innerText || '';
          itensHTML += `
            <div class="item">
              <div class="item-nome">${qtdNome}</div>
              ${obs ? `<div class="item-obs">${obs}</div>` : ''}
            </div>
          `;
        });
      }

      const conteudo = `
        <html>
        <head>
          <title>Comanda - Fome Burguer</title>
          <style>
            @page { size: 80mm auto; margin: 0; }
            body { font-family: Arial, sans-serif; font-size: 13px; margin: 0; padding: 0; background: white; }
            .comanda { width: 72mm; margin: 0 auto; padding: 10px; box-sizing: border-box; }
            .logo { text-align: center; margin-bottom: 5px; }
            .logo img { max-width: 60mm; height: auto; }
            .titulo { font-weight: bold; font-size: 15px; text-align: center; margin: 5px 0; }
            .linha { border-top: 1px dashed #000; margin: 8px 0; }
            .info { margin-bottom: 8px; }
            .info strong { display: inline-block; width: 30mm; }
            .item { margin-bottom: 6px; }
            .item-nome { font-weight: bold; }
            .item-obs { font-style: italic; font-size: 12px; margin-left: 10px; }
            .total { text-align: right; font-size: 14px; font-weight: bold; margin-top: 10px; }
            .footer { text-align: center; font-size: 11px; margin-top: 10px; }
          </style>
        </head>
        <body>
          <div class="comanda">
            <div class="logo"><img src="https://fomeburguer.com/imagens/LogoLoja.png" alt="Fome Burguer"></div>
            <div class="titulo">PEDIDO #${id}</div>
            <div class="linha"></div>
            <div class="info"><strong>Cliente:</strong> ${nomeCliente}</div>
            <div class="info"><strong>Endereço:</strong> ${endereco}</div>
            <div class="info"><strong>Pagamento:</strong> ${pagamento}</div>
            <div class="linha"></div>
            ${itensHTML}
            <div class="linha"></div>
            <div class="total">${total}</div>
            <div class="footer">Obrigado pela preferência!</div>
          </div>
          <script>
            window.onload = function() {
              window.print();
              window.onafterprint = () => window.close();
            }
          <\/script>
        </body>
        </html>
      `;

      const janela = window.open('', '_blank', 'width=400,height=800');
      janela.document.write(conteudo);
      janela.document.close();
    }

    $(document).ready(function () {
      carregarPedidos();
      setInterval(carregarPedidos, 15000);
      $('#filtroStatus').change(carregarPedidos);
    });
  </script>
</body>

</html>