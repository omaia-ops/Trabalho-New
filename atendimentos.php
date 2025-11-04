<?php
// Configurações de Conexão com o Banco de Dados
$host = "localhost"; // Geralmente 'localhost' em ambiente local
$user  = "root";      // Usuário do seu banco de dados
$pass    = "";          // Senha do seu banco de dados (deixe vazio se não tiver)
$db    = "zynk";

// 1. Tenta Conectar
$conexao = new mysqli($host, $user, $pass, $db);

// Verifica a conexão
if ($conexao->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}

$mensagem_status = "";

// 2. Lógica para Inserir Novo Ticket
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['abrir_ticket'])) {
    // Coleta e sanitiza os dados do formulário
    $nome = $conexao->real_escape_string(trim($_POST['nome_cliente']));
    $email = $conexao->real_escape_string(trim($_POST['email_cliente']));
    $assunto = $conexao->real_escape_string(trim($_POST['assunto']));
    $mensagem = $conexao->real_escape_string(trim($_POST['mensagem']));
    
    // Insere no banco (Atenção: Use prepared statements em produção!)
    $sql_inserir = "INSERT INTO tickets (nome_cliente, email_cliente, assunto, mensagem) VALUES ('$nome', '$email', '$assunto', '$mensagem')";

    if ($conexao->query($sql_inserir) === TRUE) {
        $mensagem_status = "<p style='color: var(--cor-destaque); font-weight: bold;'>✅ Ticket aberto com sucesso! Número: " . $conexao->insert_id . "</p>";
    } else {
        $mensagem_status = "<p style='color: red; font-weight: bold;'>❌ Erro ao abrir ticket: " . $conexao->error . "</p>";
    }
}

// 3. Lógica para Buscar Tickets Existentes
$tickets = [];
$sql_selecionar = "SELECT id, nome_cliente, assunto, status, data_criacao FROM tickets ORDER BY data_criacao DESC LIMIT 5";
$resultado = $conexao->query($sql_selecionar);

if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {
        $tickets[] = $row;
    }
}

// 4. Fecha a conexão com o banco
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central de Atendimento ZYNK</title>
    <link rel="stylesheet" href="atendimentos.css"> </head>
<body>

    <header class="navbar">
    <a href="index.php" class="logo">Zynk</a>

    <div class="nav-links">
        <a href="#"><i class="fas fa-shopping-bag"></i> Loja Virtual</a>
        <a href="#"><i class="fas fa-concierge-bell"></i> Serviços Zynk</a>
        <a href="acompanhar.php" style="border-color: var(--cor-secundaria);"><i class="fas fa-question-circle"></i> Acompanhar Ticket</a>
    </div>

    <div class="search-container">
        <input type="text" placeholder="Buscar página...">
    </div>

    <div class="nav-icons">
        <a href="#" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
    </div>
</header>

    <div class="container">
        <h1>Central de Atendimento ao Cliente</h1>
        
        <div class="form-ticket">
            <h2>Abrir Novo Chamado de Suporte</h2>
            <?php echo $mensagem_status; // Exibe a mensagem de sucesso/erro ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="nome_cliente">Seu Nome:</label>
                    <input type="text" id="nome_cliente" name="nome_cliente" required>
                </div>
                <div class="form-group">
                    <label for="email_cliente">Seu E-mail:</label>
                    <input type="email" id="email_cliente" name="email_cliente" required>
                </div>
                <div class="form-group">
                    <label for="assunto">Assunto do Chamado:</label>
                    <input type="text" id="assunto" name="assunto" required>
                </div>
                <div class="form-group">
                    <label for="mensagem">Descrição do Problema:</label>
                    <textarea id="mensagem" name="mensagem" rows="5" required></textarea>
                </div>
                <button type="submit" name="abrir_ticket" class="btn-submit">Enviar Ticket</button>
            </form>
        </div>

        <div class="lista-tickets">
            <h2>Status dos Últimos Tickets Abertos</h2>
            <?php if (!empty($tickets)): ?>
                <?php foreach ($tickets as $ticket): ?>
                    <?php 
                        $classe_status = 'status-aberto';
                        if ($ticket['status'] == 'Em Atendimento') {
                            $classe_status = 'status-atendimento';
                        } elseif ($ticket['status'] == 'Fechado') {
                            $classe_status = 'status-fechado';
                        }
                    ?>
                    <div class="ticket-item">
                        <strong>Ticket #<?php echo htmlspecialchars($ticket['id']); ?></strong> (<?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($ticket['data_criacao']))); ?>)
                        <br>Assunto: <?php echo htmlspecialchars($ticket['assunto']); ?>
                        <br>Status: <span class="<?php echo $classe_status; ?>"><?php echo htmlspecialchars($ticket['status']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum ticket encontrado. Seja o primeiro a abrir um chamado!</p>
            <?php endif; ?>
        </div>

    </div>

    <footer class="footer-zynk">
        <div class="footer-content">
            <div class="footer-col">
                <h4>Minha Loja & Zynk</h4>
                <p>Nossa fundação é a confiança e a inovação.</p>
            </div>
            <div class="footer-col">
                <h4>Institucional</h4>
                <ul>
                    <li><a href="#">Sobre Nós</a></li>
                    <li><a href="#">Termos de Uso</a></li>
                    <li><a href="#">Política de Privacidade</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Atendente</h4>
                <ul>
                    <li><a href="#">Registrar</a></li>
                    <li><a href="#">Login</a></li>
                    <li><a href="#">Central de Suporte</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Fale Conosco</h4>
                <p>✉️ contato@minhaloja.com</p>
                <p>📞 (99) 9999-9999</p>
            </div>
        </div>
        <div class="footer-copy">
            © 2025 Minha Loja & Zynk. Todos os direitos reservados.
        </div>
    </footer>

</body>
</html>