<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalhe Conosco | Minha Loja & Zynk</title>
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
            max-width: 1100px;
            margin: 0 auto;
        }
        
        /* Cores da Marca: Azul Marinho (#003366) e Azul Claro (#007bff) */

        /* ==================== NAVBAR (Replicada e Adaptada) ==================== */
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
            /* Estilo específico para Atendente */
            background-color: transparent;
            border-radius: 5px;
            padding: 8px 12px;
            margin-left: 10px;
        }
        
        .nav-links .btn-register {
            background-color: #28a745; /* Verde para Registro/Nova Ação */
            color: white;
        }
        
        .nav-links .btn-register:hover {
            background-color: #1e7e34;
            color: white;
            border-color: transparent;
        }

        .nav-links .btn-login {
            background-color: #007bff; /* Azul para Login/Acesso */
            color: white;
        }
        
        .nav-links .btn-login:hover {
            background-color: #0056b3;
            color: white;
            border-color: transparent;
        }
        
        /* Campo de busca removido para focar na navegação de RH */
        .search-container {
            display: none;
        }
        
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 20px;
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
            font-size: 3em;
            margin-bottom: 10px;
        }
        
        .page-hero p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        /* ==================== SEÇÕES DE CONTEÚDO ==================== */
        .section-header {
            text-align: center;
            color: #003366;
            font-size: 2em;
            margin-bottom: 30px;
        }
        
        /* Seção de Benefícios */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .benefit-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-bottom: 4px solid #007bff;
        }
        
        .benefit-card i {
            font-size: 2.5em;
            color: #007bff;
            margin-bottom: 15px;
        }

        .benefit-card h4 {
            color: #003366;
            margin-top: 0;
            font-weight: 600;
        }
        
        /* Seção de Oportunidades */
        .opportunities {
            background-color: #eaf4ff;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 50px;
        }

        .opportunity-list {
            list-style: none;
            padding: 0;
        }

        .opportunity-list li {
            background: white;
            margin-bottom: 10px;
            padding: 15px 20px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #003366;
            font-weight: 500;
        }

        .opportunity-list a {
            background-color: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9em;
        }
        
        .opportunity-list a:hover {
            background-color: #1e7e34;
            color: white;
        }

        /* Formulário de Candidatura */
        .application-form {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        .application-form label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #222;
        }

        .application-form input[type="text"],
        .application-form input[type="email"],
        .application-form input[type="file"],
        .application-form select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .application-form input[type="file"] {
            padding: 5px; /* Ajuste para input file */
        }
        
        .application-form button {
            margin-top: 25px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .application-form button:hover {
            background-color: #0056b3;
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

        .footer-section h4 {
            font-size: 1.2em;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .footer-section a {
            color: #ccc;
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a href="index.php" class="logo">Zynk</a>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-shopping-bag"></i> Loja</a>
            <a href="servicos.php"><i class="fas fa-concierge-bell"></i> Serviços</a>
            <a href="faq.php"><i class="fas fa-question-circle"></i> Ajuda</a>
            
            <a href="cadatendente.php" class="btn-register"><i class="fas fa-user-plus"></i> Registrar Atendente</a>
            <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login Atendente</a>
        </div>

        <div class="nav-icons">
            <a href="conta.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <section class="page-hero">
        <h1>Faça Parte da Nossa Equipe</h1>
        <p>Junte-se à Zynk e construa sua carreira em um ambiente de inovação e crescimento.</p>
    </section>

    <div class="container">

        <section style="text-align: center; margin-bottom: 50px;">
            <h2 class="section-header">Cultura Focada em Resultados e Pessoas</h2>
            <p style="font-size: 1.1em; max-width: 800px; margin: 0 auto;">Valorizamos a colaboração, a busca incessante por aprendizado e a diversidade. Aqui, sua ideia move o negócio.</p>
        </section>

        <section>
            <h2 class="section-header">Benefícios para Nossos Colaboradores</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <i class="fas fa-laptop-code"></i>
                    <h4>Desenvolvimento Contínuo</h4>
                    <p>Acesso a cursos, workshops e certificações pagas pela empresa.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-calendar-check"></i>
                    <h4>Horários Flexíveis</h4>
                    <p>Opções de trabalho híbrido ou remoto, promovendo o equilíbrio entre vida e trabalho.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-heartbeat"></i>
                    <h4>Saúde Completa</h4>
                    <p>Plano de saúde e odontológico de primeira linha, além de programas de bem-estar.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-money-check-alt"></i>
                    <h4>Remuneração Competitiva</h4>
                    <p>Salários acima da média do mercado e bônus por performance anual.</p>
                </div>
            </div>
        </section>
        
        <section class="opportunities">
            <h2 class="section-header" style="color: #003366; border-bottom: 3px solid #007bff; display: inline-block;">Oportunidades Disponíveis</h2>
            <ul class="opportunity-list">
                <li>
                    <span>Desenvolvedor Full Stack Sênior</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
                <li>
                    <span>Especialista em Cibersegurança Júnior (Zynk)</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
                <li>
                    <span>Analista de Suporte e Atendimento (Atendente)</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
                <li>
                    <span>Gerente de E-commerce (Minha Loja)</span>
                    <a href="#application-form">Candidatar-se</a>
                </li>
            </ul>
        </section>

        <section class="application-form" id="application-form">
            <h2 class="section-header" style="border-bottom: 3px solid #007bff; display: inline-block;">Deixe Seu Currículo</h2>
            <p style="text-align: center; margin-bottom: 20px;">Preencha seus dados e anexe seu currículo. Entraremos em contato!</p>
            <form action="processa_candidatura.php" method="POST" enctype="multipart/form-data">
                <label for="nome">Nome Completo</label>
                <input type="text" id="nome" name="nome" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="area">Área de Interesse</label>
                <select id="area" name="area" required>
                    <option value="">Selecione uma área</option>
                    <option value="ti">Tecnologia e TI</option>
                    <option value="atendimento">Atendimento e Suporte (Atendente)</option>
                    <option value="vendas">Vendas e Comercial</option>
                    <option value="marketing">Marketing e E-commerce</option>
                    <option value="outras">Outras</option>
                </select>

                <label for="curriculo">Anexar Currículo (PDF ou DOCX)</label>
                <input type="file" id="curriculo" name="curriculo" accept=".pdf,.docx" required>

                <button type="submit"><i class="fas fa-paper-plane"></i> Enviar Candidatura</button>
            </form>
        </section>

    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Zynk</h4>
                <p>Construindo carreiras e inovações.</p>
            </div>

            <div class="footer-section">
                <h4>Links Rápidos</h4>
                <ul>
                    <li><a href="index.php">Loja Virtual</a></li>
                    <li><a href="servicos.php">Serviços Zynk</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Atendente</h4>
                <ul>
                    <li><a href="registro_atendente.php">Registrar</a></li>
                    <li><a href="login_atendente.php">Login</a></li>
                    <li><a href="central_atendente.php">Central do Atendente</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contato</h4>
                <p><i class="fas fa-phone"></i> (99) 9999-9999</p>
                <p><i class="fas fa-envelope"></i> rh@minhaloja.com</p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2025 Minha Loja & Zynk. Todos os direitos reservados.
        </div>
    </footer>
</body>
</html>