<?php
session_start();
if (!isset($_SESSION['cliente_id'])) {
    header('Location: ../login_cliente.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Central de Ajuda - Fome Burguer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
            padding-bottom: 90px;
            font-family: 'Segoe UI', sans-serif;
        }

        .ajuda-header {
            background: #d62828;
            color: white;
            padding: 40px 20px;
            text-align: center;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
        }

        .ajuda-header h2 {
            font-size: 24px;
            font-weight: bold;
        }

        .ajuda-conteudo {
            margin-top: -25px;
            padding: 20px 15px;
        }

        .accordion-button {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
        }

        .accordion-button:not(.collapsed) {
            background-color: #ffe5e5;
            color: #d62828;
        }

        .accordion-body {
            font-size: 0.95rem;
        }

        .barra-inferior {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: #fff;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 9999;
        }

        .barra-inferior .nav-item {
            flex: 1;
            text-align: center;
            color: #444;
            font-size: 0.8rem;
            text-decoration: none;
            padding: 6px 0;
        }

        .barra-inferior .nav-item i {
            font-size: 0.8rem;
            display: block;
            margin-bottom: 1px;
        }

        .barra-inferior .nav-item.active {
            color: #d62828;
        }
    </style>
</head>

<body>

    <div class="ajuda-header">
        <h2>Central de Ajuda</h2>
        <p class="mt-2">Tire suas dúvidas rapidamente! 📚</p>
    </div>

    <div class="ajuda-conteudo container">
        <div class="accordion" id="accordionAjuda">

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne">
                        Como faço um pedido?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionAjuda">
                    <div class="accordion-body">
                        Navegue pelo nosso cardápio, adicione os produtos na sacola, escolha a forma de pagamento e
                        finalize seu pedido pelo WhatsApp! 🚀
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo">
                        Como altero meus dados?
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionAjuda">
                    <div class="accordion-body">
                        No menu "Perfil", clique em "Alterar Dados" para atualizar seu nome, telefone, e endereço. 😉
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree">
                        Como vejo meus pedidos anteriores?
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionAjuda">
                    <div class="accordion-body">
                        Vá em "Pedidos" no menu inferior e consulte o histórico dos seus pedidos realizados! 📜
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFour">
                        Esqueci minha senha, e agora?
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionAjuda">
                    <div class="accordion-body">
                        Basta ir na tela de login, clicar em "Esqueceu sua senha?" e seguir as instruções para
                        redefinir. 🔒
                    </div>
                </div>
            </div>

        </div>
    </div>

    <nav class="barra-inferior">
        <a href="../index.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Início</span>
        </a>
        <a href="pedidos.php" class="nav-item">
            <i class="fas fa-receipt"></i>
            <span>Pedidos</span>
        </a>
        <a href="perfil.php" class="nav-item active">
            <i class="fas fa-user"></i>
            <span>Perfil</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>