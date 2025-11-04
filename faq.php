<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perguntas Frequentes | Minha Loja & Zynk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ==================== ESTILO GERAL ==================== */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        a {
            text-decoration: none;
            color: #003366;
            transition: color 0.3s, opacity 0.3s;
        }

        a:hover {
            color: #007bff;
            opacity: 0.9;
        }

        .container {
            padding: 40px 4%;
            max-width: 1000px; /* Mais focado para conteúdo de texto */
            margin: 0 auto;
        }
        
        /* Cores da Marca: Azul Marinho (#003366) e Azul Claro (#007bff) */

        /* ==================== NAVBAR (Replicada) ==================== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 10px 4%;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #003366;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .nav-links a {
            font-size: 15px;
            font-weight: 500;
            padding: 10px 0;
            border-bottom: 2px solid transparent;
        }

        .nav-links a:hover {
            border-color: #007bff;
        }

        /* Campo de busca (Oculto ou simplificado para manter o foco) */
        .search-container {
            max-width: 250px;
            margin: 0 40px;
        }

        .search-container input {
            width: 100%;
            padding: 8px 15px;
            border: 1px solid #ccc;
            border-radius: 25px;
            font-size: 14px;
        }
        
        .nav-icons i {
            font-size: 20px;
            color: #003366;
            cursor: pointer;
        }

        /* ==================== CABEÇALHO/HERO DA PÁGINA ==================== */
        .page-hero {
            background: linear-gradient(135deg, #003366, #0059b3);
            padding: 80px 4%;
            text-align: center;
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
        }

        .page-hero h1 {
            font-size: 2.8em;
            margin-bottom: 5px;
        }
        
        .page-hero p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        /* ==================== ACORDEÃO (FAQ) ==================== */
        .faq-section {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .faq-section h2 {
            text-align: center;
            color: #003366;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .accordion-item {
            border-bottom: 1px solid #eee;
        }

        .accordion-button {
            background-color: #f9f9f9;
            color: #003366;
            cursor: pointer;
            padding: 18px;
            width: 100%;
            text-align: left;
            border: none;
            outline: none;
            font-size: 18px;
            font-weight: 600;
            transition: background-color 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .accordion-button:hover {
            background-color: #eaf4ff;
        }

        .accordion-button .icon {
            font-size: 1.2em;
            transition: transform 0.3s;
        }
        
        /* Rotação do ícone quando ativo */
        .accordion-button.active .icon {
            transform: rotate(180deg);
            color: #007bff;
        }

        .accordion-content {
            padding: 0 18px;
            background-color: white;
            overflow: hidden;
            max-height: 0; /* Começa fechado */
            transition: max-height 0.3s ease-out;
            border-left: 5px solid #007bff;
            border-right: 1px solid #eee;
        }

        .accordion-content p {
            padding: 10px 0 20px 0;
            line-height: 1.6;
        }

        /* ==================== RODAPÉ (Replicada) ==================== */
        .footer {
            background-color: #003366;
            color: #ffffff;
            padding: 40px 4%;
            border-top: 5px solid #007bff;
            margin-top: 50px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .footer-section {
            min-width: 200px;
        }

        .footer-section h4 {
            font-size: 1.2em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .footer-section p, .footer-section ul {
            font-size: 0.95em;
            margin: 0 0 10px 0;
            padding: 0;
            list-style: none;
        }

        .footer-section a {
            color: #ccc;
        }

        .footer-section a:hover {
            color: #ffffff;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a href="index.php" class="logo">Zynk</a>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-shopping-bag"></i> Loja Virtual</a>
            <a href="servicos.php"><i class="fas fa-concierge-bell"></i> Serviços Zynk</a>
            <a href="#" style="border-color: #007bff;"><i class="fas fa-question-circle"></i> Ajuda (FAQ)</a>
        </div>

        <div class="search-container">
            <input type="text" placeholder="Buscar pergunta...">
        </div>

        <div class="nav-icons">
            <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <section class="page-hero">
        <h1>Central de Ajuda: Perguntas Frequentes</h1>
        <p>Encontre rapidamente respostas para suas dúvidas sobre compras, serviços e suporte.</p>
    </section>

    <div class="container">
        <section class="faq-section">
            <h2>Dúvidas Mais Comuns</h2>

            <div class="category-header" style="color: #003366; font-size: 1.4em; font-weight: 700; margin-top: 30px; padding: 10px 0;">
                <i class="fas fa-shopping-cart" style="margin-right: 10px;"></i> Compras e Pedidos
            </div>
            
            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Como posso rastrear meu pedido?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Após a confirmação do pagamento, você receberá um e-mail com o código de rastreio e um link para acompanhar a entrega no site da transportadora em até 48 horas úteis.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Qual o prazo de troca e devolução?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Oferecemos 7 dias corridos após o recebimento do produto para trocas ou devoluções por desistência, conforme o Código de Defesa do Consumidor. Para defeitos, o prazo é de 90 dias.</p>
                </div>
            </div>
            
            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Quais formas de pagamento são aceitas?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Aceitamos Pix, Boleto Bancário e Cartões de Crédito (em até 12x sem juros em produtos selecionados) das bandeiras Visa, Mastercard, Elo e Amex.</p>
                </div>
            </div>

            <div class="category-header" style="color: #003366; font-size: 1.4em; font-weight: 700; margin-top: 30px; padding: 10px 0;">
                <i class="fas fa-cogs" style="margin-right: 10px;"></i> Soluções Digitais (Zynk)
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    Como solicitar um orçamento para desenvolvimento Web?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Você pode solicitar um orçamento através do nosso formulário na página de <a href="servicos.php">Serviços Zynk</a>, ou enviando um e-mail detalhando seu projeto para <a href="mailto:contato@zynk.com">contato@zynk.com</a>.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    A Zynk oferece garantia para os serviços de Cibersegurança?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>Sim. Todos os nossos serviços de segurança incluem um período de suporte pós-implementação e garantia contra falhas de configuração, conforme detalhado no contrato de serviço.</p>
                </div>
            </div>
            
            <div class="accordion-item">
                <button class="accordion-button" aria-expanded="false">
                    O que é Automação de Processos (RPA)?
                    <span class="icon"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="accordion-content">
                    <p>RPA (Robotic Process Automation) é a tecnologia que permite configurar softwares (robôs) para emular ações humanas em processos digitais, como coleta de dados, preenchimento de formulários e processamento de transações.</p>
                </div>
            </div>
        </section>
        
        <section style="text-align: center; margin-top: 50px; background: #eaf4ff; padding: 30px; border-radius: 10px; border: 1px solid #007bff;">
            <h3 style="color: #003366;">Não encontrou sua resposta?</h3>
            <p>Entre em contato diretamente com a nossa equipe de suporte para atendimento personalizado.</p>
            <a href="suporte.php" style="display: inline-block; background-color: #007bff; color: white; padding: 12px 30px; border-radius: 30px; font-weight: 600; margin-top: 15px;">
                Falar com Suporte <i class="fas fa-headset"></i>
            </a>
        </section>

    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Minha Loja & Zynk</h4>
                <p>Soluções completas: E-commerce e Transformação Digital.</p>
            </div>

            <div class="footer-section">
                <h4>Links Rápidos</h4>
                <ul>
                    <li><a href="index.php">Loja Virtual</a></li>
                    <li><a href="servicos.php">Serviços Zynk</a></li>
                    <li><a href="trabalheconosco.php">Trabalhe Conosco</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Ajuda</h4>
                <ul>
                    <li><a href="rastreio.php">Rastrear Pedido</a></li>
                    <li><a href="trocas.php">Trocas e Devoluções</a></li>
                    <li><a href="suporte.php">Abrir Chamado</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Localização</h4>
                <p><i class="fas fa-map-marker-alt"></i> Brasil</p>
                <p><i class="fas fa-envelope"></i> contato@minhaloja.com</p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2025 Minha Loja & Zynk. Todos os direitos reservados.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const accordionButtons = document.querySelectorAll('.accordion-button');

            accordionButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const content = button.nextElementSibling;
                    const isActive = button.classList.contains('active');

                    // Fecha todos os outros acordeões
                    accordionButtons.forEach(otherButton => {
                        if (otherButton !== button && otherButton.classList.contains('active')) {
                            otherButton.classList.remove('active');
                            otherButton.setAttribute('aria-expanded', 'false');
                            otherButton.nextElementSibling.style.maxHeight = null;
                        }
                    });

                    // Abre ou fecha o acordeão clicado
                    if (!isActive) {
                        button.classList.add('active');
                        button.setAttribute('aria-expanded', 'true');
                        // Define max-height para a altura real do conteúdo
                        content.style.maxHeight = content.scrollHeight + "px";
                    } else {
                        button.classList.remove('active');
                        button.setAttribute('aria-expanded', 'false');
                        content.style.maxHeight = null; // Fecha
                    }
                });
            });
        });
    </script>

</body>
</html>