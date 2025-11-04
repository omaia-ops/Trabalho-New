<?php
include("conecta.php");

$conexao = new mysqli($host, $user, $pass, $db);

if ($conexao->connect_error) {
    die("Conexão falhou: " . $conexao->connect_error);
}

// Inclua a conexão real aqui:
// include_once("conecta.php"); 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avaliacao_suporte'])) {
    // --- SIMULAÇÃO DE CONEXÃO ---
    // Substitua esta simulação pela sua lógica real de inclusão e conexão
    $conexao = false; // Simulação de que a conexão não foi estabelecida para fins de demonstração

    if (!$conexao) {
        echo "<p style='color: orange; text-align: center; padding: 10px; background: #fff3cd; border: 1px solid #ffeeba; border-radius: 5px; max-width: 600px; margin: 20px auto;'>⚠️ **AVISO:** A lógica de banco de dados (PHP) está desabilitada nesta visualização de código. Para funcionar, você precisa do arquivo 'conecta.php' e um banco de dados MySQL.</p>";
    } else {
        // Recebendo os dados do formulário de feedback (Lógica Real do PHP)
        $avaliacao_suporte = $_POST['avaliacao_suporte'];
        $ponto_positivo = $_POST['ponto_positivo'];
        $ponto_melhorar = $_POST['ponto_melhorar'];
        $recomendacao = $_POST['recomendacao'];
        $comentario = !empty($_POST['comentario']) ? $_POST['comentario'] : null;

        // Inserção no banco
        $sql = "INSERT INTO feedback_tecnologia
                (avaliacao_suporte, ponto_positivo, ponto_melhorar, recomendacao, comentario)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sssss", $avaliacao_suporte, $ponto_positivo, $ponto_melhorar, $recomendacao, $comentario);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ Feedback enviado com sucesso!</p>";
        } else {
            echo "<p style='color: red;'>❌ Erro ao enviar feedback: " . $stmt->error . "</p>";
        }

        $stmt->close();
        $conexao->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zynk Soluções Digitais | Nossos Serviços</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ==================== ESTILO GERAL ==================== */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif; /* Coerente com a primeira página */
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
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ==================== NAVBAR (Replicada da Loja Virtual) ==================== */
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
        
        /* Links principais e Ícones são simples nesta página secundária */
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

        /* Campo de busca não é essencial na página de Serviços, pode ser simplificado */
        .search-container {
            flex-grow: 1;
            max-width: 400px;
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

        .nav-icons i:hover {
            color: #007bff;
        }

        /* ==================== CABEÇALHO/HERO DA PÁGINA ==================== */
        .page-hero {
            background: linear-gradient(135deg, #003366, #0059b3); /* Azul Marinho para contraste */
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

        /* ==================== SEÇÃO DE SERVIÇOS (Cards) ==================== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
            margin-bottom: 40px;
        }

        .service-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-top: 5px solid #007bff; /* Detalhe azul */
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .service-card i {
            font-size: 3em;
            color: #007bff;
            margin-bottom: 15px;
        }

        .service-card h3 {
            color: #003366;
            margin-top: 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }

        .service-card .price {
            font-weight: 700;
            color: #28a745; /* Verde para preço/valor */
            margin-top: 10px;
        }
        
        /* ==================== DESTAQUES (Vantagens) ==================== */
        .highlights {
            background-color: #eaf4ff;
            padding: 30px;
            border-left: 6px solid #007bff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }
        
        .highlights h2 {
            color: #003366;
        }

        .highlights ul {
            list-style: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .highlights li {
            background: #ffffff;
            padding: 10px 15px;
            border-radius: 20px;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .highlights li i {
            color: #28a745; /* Cor de sucesso */
            margin-right: 8px;
        }
        
        /* ==================== FORMULÁRIOS (Feedback e Dúvida) ==================== */
        .form-section {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 50px;
        }

        h2 {
            color: #003366;
            margin-bottom: 25px;
            border-bottom: 2px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #222;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box; /* Garante que o padding não aumente a largura */
        }

        button {
            margin-top: 25px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
            width: 100%; /* Botão Full Width */
        }

        button:hover {
            background-color: #0056b3;
        }
        
        /* ==================== RODAPÉ (Replicado da Loja Virtual) ==================== */
        .footer {
            background-color: #003366;
            color: #ffffff;
            padding: 40px 4%;
            border-top: 5px solid #007bff;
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

        /* ==================== RESPONSIVIDADE ==================== */
        @media (max-width: 900px) {
            .navbar {
                flex-wrap: wrap;
            }
            .search-container {
                order: 3;
                width: 100%;
                margin: 10px 0 0 0;
            }
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a href="index.php" class="logo">Zynk</a> <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> Loja Virtual</a>
            <a href="#"><i class="fas fa-concierge-bell"></i> Serviços Zynk</a> <a href="trabalheconosco.php"><i class="fas fa-briefcase"></i> Trabalhe Conosco</a>
        </div>

        <div class="search-container">
            <input type="text" placeholder="Buscar serviços ou artigos...">
        </div>

        <div class="nav-icons">
            <a href="cadastro.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
        </div>
    </header>

    <section class="page-hero">
        <h1>Zynk Soluções Digitais</h1>
        <p>Inovação, Tecnologia e Soluções Inteligentes para o Futuro do seu Negócio.</p>
    </section>

    <div class="container">

        <section>
            <h2>Nossos Serviços</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-code"></i>
                    <h3>Desenvolvimento Web</h3>
                    <p>Criação de sites, sistemas e e-commerces sob medida com as tecnologias mais modernas.</p>
                    <p class="price">A partir de R$ 1.200,00</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-robot"></i>
                    <h3>Automação de Processos (RPA)</h3>
                    <p>Robôs e scripts que otimizam fluxos de trabalho, aumentando a eficiência operacional.</p>
                    <p class="price">A partir de R$ 800,00</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-lock"></i>
                    <h3>Consultoria em Cibersegurança</h3>
                    <p>Proteção avançada contra ameaças digitais e auditoria de vulnerabilidades de sistemas.</p>
                    <p class="price">R$ 1.500,00 (Avaliação Inicial)</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-brain"></i>
                    <h3>Inteligência Artificial</h3>
                    <p>Modelos de IA personalizados para análise preditiva, chatbots e otimização de dados.</p>
                    <p class="price">Consulte-nos</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-cloud"></i>
                    <h3>Infraestrutura em Nuvem</h3>
                    <p>Implantação e gestão de servidores em AWS, Azure e Google Cloud com escalabilidade.</p>
                    <p class="price">A partir de R$ 900,00/mês</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-bullhorn"></i>
                    <h3>Estratégias de Marketing</h3>
                    <p>Gestão de campanhas digitais (Google Ads, Meta Ads) e SEO para maior visibilidade.</p>
                    <p class="price">Consulte</p>
                </div>
            </div>
        </section>

        <section class="highlights">
            <h2><i class="fas fa-star" style="color:#007bff;"></i> Por que escolher a Zynk?</h2>
            <ul>
                <li><i class="fas fa-check-circle"></i> Equipe técnica altamente especializada;</li>
                <li><i class="fas fa-check-circle"></i> Soluções escaláveis e seguras;</li>
                <li><i class="fas fa-check-circle"></i> Suporte 24/7 dedicado;</li>
                <li><i class="fas fa-check-circle"></i> Metodologia ágil e transparente;</li>
                <li><i class="fas fa-check-circle"></i> Foco no Retorno sobre o Investimento (ROI).</li>
            </ul>
        </section>

        <section class="form-section">
            <h2><i class="fas fa-question-circle"></i> Tire suas Dúvidas</h2>
            <p>Entre em contato com nossos especialistas e solicite um orçamento sem compromisso.</p>
            <form action="perguntar.php" method="POST">
                <label for="nome">Seu nome</label>
                <input type="text" id="nome" name="nome" required>

                <label for="email">Seu e-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="assunto">Assunto</label>
                <select id="assunto" name="assunto" required>
                    <option value="">Selecione o serviço de interesse</option>
                    <option value="web">Desenvolvimento Web</option>
                    <option value="automacao">Automação de Processos</option>
                    <option value="seguranca">Cibersegurança</option>
                    <option value="ia">Inteligência Artificial</option>
                    <option value="outros">Outros</option>
                </select>

                <label for="pergunta">Mensagem</label>
                <textarea id="pergunta" name="pergunta" rows="5" required></textarea>

                <button type="submit">Enviar Mensagem</button>
            </form>
        </section>

        <section class="form-section">
            <h2><i class="fas fa-comment-dots"></i> Feedback sobre o Suporte</h2>
            <p>Se você já foi atendido, ajude-nos a melhorar nossos serviços com seu feedback sincero.</p>
            <form action="" method="POST">
                <label>Como você avalia o suporte técnico?</label>
                <select name="avaliacao_suporte" required>
                    <option value="">Selecione</option>
                    <option value="excelente">⭐️⭐️⭐️⭐️⭐️ Excelente</option>
                    <option value="bom">⭐️⭐️⭐️⭐️ Bom</option>
                    <option value="regular">⭐️⭐️⭐️ Regular</option>
                    <option value="ruim">⭐️⭐️ Ruim</option>
                </select>

                <label>Pontos positivos que você notou</label>
                <input type="text" name="ponto_positivo" placeholder="Ex: Agilidade, clareza, solução eficiente." required>

                <label>O que podemos melhorar no atendimento?</label>
                <input type="text" name="ponto_melhorar" placeholder="Ex: Tempo de espera, comunicação inicial." required>

                <label>Você recomendaria a Zynk para outras empresas?</label>
                <select name="recomendacao" required>
                    <option value="">Selecione</option>
                    <option value="sim">Sim</option>
                    <option value="nao">Não</option>
                </select>

                <label>Comentário adicional (opcional)</label>
                <textarea name="comentario" rows="4" placeholder="Deixe suas observações finais aqui."></textarea>

                <button type="submit">Enviar Feedback</button>
            </form>
        </section>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Zynk Soluções</h4>
                <p>Parceira na sua transformação digital. Inovação e segurança para o seu negócio.</p>
            </div>

            <div class="footer-section">
                <h4>Links Rápidos</h4>
                <ul>
                    <li><a href="sobre.php">Sobre a Zynk</a></li>
                    <li><a href="portifolio.php">Portifólio</a></li>
                    <li><a href="contato.php">Fale Conosco</a></li>
                    <li><a href="politica.php">Termos de Serviço</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Suporte</h4>
                <ul>
                    <li><a href="faq.php">Central de Ajuda (FAQ)</a></li>
                    <li><a href="suporte.php">Abrir Chamado</a></li>
                    <li><a href="area_cliente.php">Área do Cliente</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Localização</h4>
                <p><i class="fas fa-map-marker-alt"></i> Rua da Inovação, 456 - Tech City</p>
                <p><i class="fas fa-envelope"></i> contato@zynk.com</p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2025 Zynk Soluções Digitais. Todos os direitos reservados.
        </div>
    </footer>
</body>
</html>