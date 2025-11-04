<?php
include_once("conecta.php");

$sql = "SELECT * FROM produtos ORDER BY qtd DESC LIMIT 4";

$dados = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Loja Virtual Profissional | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ==================== ESTILO GERAL ==================== */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            /* Fonte moderna */
            background-color: #f5f7fa;
            /* Fundo suave */
            color: #333;
        }

        /* Cores da Marca: Azul Marinho (#003366) e Azul Claro (#007bff) */

        a {
            text-decoration: none;
            color: #003366;
            transition: color 0.3s, opacity 0.3s;
        }

        a:hover {
            color: #007bff;
            opacity: 0.9;
        }

        /* ==================== NAVBAR SUPERIOR (Header Principal) ==================== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 10px 4%;
            /* Padding ajustado para melhor responsividade */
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

        .nav-links,
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a,
        .dropdown-btn {
            font-size: 15px;
            font-weight: 500;
            padding: 10px 0;
            border-bottom: 2px solid transparent;
        }

        .nav-links a:hover {
            border-color: #007bff;
        }

        /* ==================== CAMPO DE BUSCA ==================== */
        .search-container {
            flex-grow: 1;
            /* Permite que o campo de busca ocupe espaço central */
            max-width: 400px;
            margin: 0 40px;
        }

        .search-container input {
            width: 100%;
            padding: 10px 20px;
            border: 1px solid #ccc;
            border-radius: 25px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .search-container input:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        /* ==================== DROPDOWN (Categorias) ==================== */
        .dropdown {
            position: relative;
        }

        .dropdown-btn {
            background: none;
            border: none;
            color: #003366;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            /* Abaixo do botão */
            left: 0;
            background-color: #fff;
            min-width: 240px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
            z-index: 200;
            flex-direction: column;
            padding: 8px 0;
        }

        .dropdown-content a {
            padding: 12px 20px;
            color: #333;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f0f0f0;
            color: #003366;
        }

        /* Submenu (para Listagens Gerais) */
        .submenu {
            position: relative;
        }

        .submenu-content {
            display: none;
            position: absolute;
            left: 100%;
            /* Abre para a direita */
            top: 0;
            background-color: #fff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
            min-width: 220px;
            padding: 8px 0;
        }

        .submenu:hover .submenu-content {
            display: block;
        }

        /* Mostrar o dropdown ao passar o mouse ou clicar (com JS) */
        /* Note: O JS controlará o display: flex/none para melhor experiência em mobile */

        /* ==================== NAVBAR INFERIOR (Categorias/Breadcrumbs - Removida) ==================== */
        /* A navbar inferior original foi integrada à superior ou substituída por seções de conteúdo */

        /* ==================== ICONES DE NAVEGAÇÃO ==================== */
        .nav-icons i {
            font-size: 20px;
            color: #003366;
            cursor: pointer;
        }

        .nav-icons i:hover {
            color: #007bff;
        }

        /* ==================== CONTEÚDO PRINCIPAL (Main) ==================== */
        main {
            padding: 20px 4%;
        }

        /* Destaques / Carrossel */
        .hero-section {
            background-color: #e3f2fd;
            /* Azul claro para destaque */
            color: #003366;
            padding: 80px 4%;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .hero-section h1 {
            font-size: 3em;
            margin-bottom: 10px;
        }

        .hero-section p {
            font-size: 1.2em;
            margin-bottom: 30px;
        }

        .hero-button {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: background-color 0.3s;
        }

        .hero-button:hover {
            background-color: #0056b3;
            color: white;
        }

        /* Seção de Produtos */
       /* Estilo para a seção inteira. 
  (Traduzi .product-section para .secao-produto) 
*/
.secao-produto h2 {
    text-align: center;
    font-size: 2em;
    color: #003366;
    margin-bottom: 30px;
    border-bottom: 3px solid #007bff;
    display: inline-block;
    padding-bottom: 5px;
    width: fit-content;
    margin-left: auto;
    margin-right: auto;
}

/* Traduzido de .product-grid para .grade-produto 
*/
.grade-produto {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

/* Traduzido de .product-card para .cartao-produto 
*/
.cartao-produto {
    background-color: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.cartao-produto:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

/* Estilo para a imagem DENTRO do cartão.
  (Veja a recomendação abaixo sobre isso!)
*/
.cartao-produto img {
    width: 100%;
    height: 200px;
    object-fit: cover; /* 'cover' é geralmente melhor que 'contain' para preencher */
    border-radius: 6px;
    margin-bottom: 15px;
}

/* Traduzido de .product-card h3 para .titulo-produto 
*/
.titulo-produto {
    font-size: 1.2em;
    margin: 10px 0;
    color: #003366;
    /* Adicionado para garantir alinhamento caso um título tenha 2 linhas */
    min-height: 44px; 
}

/* Adicionei este estilo para .descricao-produto (que não tinha no seu CSS)
*/
.descricao-produto {
    font-size: 0.9em;
    color: #666;
    margin-bottom: 15px;
    min-height: 60px; /* Ajuda a alinhar os cartões */
}

/* Traduzido de .price para .preco-produto 
*/
.preco-produto {
    font-size: 1.4em;
    color: #d9534f;
    font-weight: 700;
    margin-bottom: 15px;
}

/* Traduzido de .add-to-cart para .adicionar-carrinho-btn 
*/
.adicionar-carrinho-btn {
    background-color: #28a745;
    color: white;
    padding: 8px 20px;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    transition: background-color 0.3s;
    font-weight: 500;
    width: 100%; /* Faz o botão ocupar todo o espaço */
}

.adicionar-carrinho-btn:hover {
    background-color: #1e7e34;
}
        /* ==================== RODAPÉ (Footer) ==================== */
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
            /* Para responsividade */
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

        .footer-section p,
        .footer-section ul {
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

        .social-icons a {
            font-size: 20px;
            margin-right: 15px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ==================== RESPONSIVIDADE (Mobile) ==================== */
        @media (max-width: 992px) {
            .navbar {
                flex-wrap: wrap;
                padding: 15px 20px;
            }

            .nav-links {
                display: none;
                /* Esconde links principais no mobile para economizar espaço */
            }

            .search-container {
                order: 3;
                /* Move a busca para a linha de baixo no mobile */
                width: 100%;
                max-width: none;
                margin: 10px 0 0 0;
            }

            .nav-icons {
                gap: 15px;
            }

            .hero-section {
                padding: 50px 20px;
            }

            .hero-section h1 {
                font-size: 2em;
            }

            .footer-content {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="index.php" class="logo">Zynk</a>

        <div class="nav-links">

            <div class="dropdown">
                <button class="dropdown-btn" aria-expanded="false" aria-controls="categories-menu">
                    <i class="fas fa-list"></i> Categorias
                </button>
                <div class="dropdown-content" id="categories-menu">
                    <div class="submenu">
                        <a href="#">Listagens <i class="fas fa-chevron-right" style="float: right;"></i></a>

                        <div class="submenu-content">
                            <a href="listaclientes.php?cat=smartphones">Clientes</a>
                            <a href="listapedidos.php?cat=notebooks">Pedidos</a>
                            <a href="listasuporte.php?cat=tv">Suportes</a>
                        </div>
                    </div>
                    <a href="atendimentos.php?cat=moda"><i class="fas fa-tshirt"></i> Atendimentos</a>
                    <a href="produtos.php?cat=casa"><i class="fas fa-home"></i> Casa & Decoração</a>
                    <a href="produtos.php?cat=esportes"><i class="fas fa-dumbbell"></i> Esportes</a>
                </div>
            </div>
            <a href="ofertas.php"><i class="fas fa-tags"></i> Ofertas do Dia</a>
            <a href="servicos.php"><i class="fas fa-concierge-bell"></i> Serviços</a>
        </div>

        <div class="search-container">
            <input type="text" placeholder="Buscar produtos, marcas, categorias...">
        </div>

        <div class="nav-icons">
            <a href="cadastro.php" title="Minha Conta"><i class="fas fa-user-circle"></i></a>
            <a href="favoritos.php" title="Favoritos"><i class="fas fa-heart"></i></a>
            <a href="loja.php" title="Meu Carrinho"><i class="fas fa-shopping-cart"></i></a>
        </div>
    </header>

    <main>

        <section class="hero-section">
            <h1>🛍️ Ofertas Exclusivas: A Tecnologia que Você Precisa!</h1>
            <p>Aproveite até 50% de desconto em toda a linha de eletrônicos neste mês.</p>
            <a href="ofertas.php" class="hero-button">Ver Todas as Ofertas</a>
        </section>

        <section class="product-section">
            <h2>🔥 Produtos Mais Vendidos</h2>
            <div class="grade-produto" id="gradeProduto">
    <?php
    // Este loop agora só vai rodar para os 4 produtos
    // com maior estoque, graças à consulta SQL que fizemos antes.
    while ($item = mysqli_fetch_array($dados)) {
        $imagem = htmlspecialchars($item['imagem'] ?? '');
        
        // Usei 'descrica' baseado na imagem do seu banco (image_b97cf0.png)
        $descricao = nl2br(htmlspecialchars($item['descrica'] ?? '')); 
        
        $produto = htmlspecialchars($item['produto']);
        $id = (int)($item['id_produto'] ?? 0); // Usei id_produto (do seu banco)
        $preco = (float)$item['preco'];
        $estoque = (int)($item['qtd'] ?? 0); // Usei qtd (do seu banco)
    ?>
        <div class="cartao-produto" data-produto="<?= $produto ?>">

            <h4 class="titulo-produto"><?= $produto ?></h4>

            <?php if (!empty($imagem)): ?>
                <div style="width: 100%; height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                    <img src="<?= $imagem ?>" alt="Imagem de <?= $produto ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                </div>
            <?php endif; ?>

            <p class="descricao-produto"><?= $descricao ?></p>

            <div class="preco-produto">
                R$ <?= number_format($preco, 2, ',', '.') ?>
            </div>

            <div style="margin-top:10px;">
                <button class="adicionar-carrinho-btn"
                    data-id="<?= $id ?>"
                    data-produto="<?= htmlspecialchars($produto, ENT_QUOTES) ?>"
                    data-preco="<?= $preco ?>"
                    data-estoque="<?= $estoque ?>"
                    data-imagem="<?= htmlspecialchars($imagem, ENT_QUOTES) ?>"
                    data-descricao="<?= htmlspecialchars($descricao, ENT_QUOTES) ?>">

                    Adicionar ao Carrinho
                </button>
            </div>
        </div>
    <?php
    }
    ?>
</div>

        </section>

        <section class="secao-produto">
    
    <h2>💡 Por Que Comprar Conosco?</h2>
    
    <div class="grade-produto" id="vantagens-grid">

        <div class="cartao-produto" id="vantagem-card">
            <i class="fas fa-shipping-fast fa-3x"></i>
            <h3>Entrega Rápida</h3>
            <p>Receba seus produtos em tempo recorde com nosso serviço de entrega prioritário.</p>
        </div>

        <div class="cartao-produto" id="vantagem-card">
            <i class="fas fa-shield-alt fa-3x"></i>
            <h3>Compra Segura</h3>
            <p>Seus dados protegidos com a mais alta criptografia de ponta a ponta.</p>
        </div>

        <div class="cartao-produto" id="vantagem-card">
            <i class="fas fa-handshake fa-3x"></i>
            <h3>Suporte 24h</h3>
            <p>Equipe dedicada pronta para te ajudar a qualquer hora do dia.</p>
        </div>

        <div class="cartao-produto" id="vantagem-card">
            <i class="fas fa-money-check-alt fa-3x"></i>
            <h3>Melhores Preços</h3>
            <p>Garantia de menor preço e promoções imperdíveis todos os dias.</p>
        </div>

    </div>
</section>

    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Zynk</h4>
                <p>Nossa missão é levar a você os melhores produtos com excelência em atendimento e segurança.</p>
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Informações</h4>
                <ul>
                    <li><a href="sobre.php">Sobre Nós</a></li>
                    <li><a href="trabaconos.php">Trabalhe Conosco</a></li>
                    <li><a href="sobre.php">Termos de Uso</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Ajuda e Suporte</h4>
                <ul>
                    <li><a href="faq.php">FAQ - Perguntas Frequentes</a></li>
                    <li><a href="trocas.php">Trocas e Devoluções</a></li>
                    <li><a href="atendimentos.php">Fale Conosco</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contatos</h4>
                <p><i class="fas fa-phone"></i> (55) 41 9667-1034</p>
                <p><i class="fas fa-envelope"></i> zynkoriginal002@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Rua Principal, 123 - Centro, Cidade - UF</p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2025 Zynk. Todos os direitos reservados.
        </div>
    </footer>

    <script>
        // Função para mostrar/esconder o dropdown ao clicar
        document.querySelectorAll('.dropdown-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const menu = this.nextElementSibling;
                // Fecha outros menus abertos, exceto submenus
                document.querySelectorAll('.dropdown-content').forEach(otherMenu => {
                    if (otherMenu !== menu) {
                        otherMenu.style.display = 'none';
                        otherMenu.parentElement.querySelector('.dropdown-btn').setAttribute('aria-expanded', 'false');
                    }
                });

                // Alterna o menu atual
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                menu.style.display = isExpanded ? 'none' : 'flex';
                this.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
            });
        });

        // Fechar dropdown ao clicar fora
        document.addEventListener('click', function(event) {
            document.querySelectorAll('.dropdown-content').forEach(menu => {
                if (!menu.parentElement.contains(event.target)) {
                    menu.style.display = 'none';
                    menu.parentElement.querySelector('.dropdown-btn').setAttribute('aria-expanded', 'false');
                }
            });
        });

        // Simulação de hover para Submenu (melhor experiência em desktop)
        document.querySelectorAll('.submenu').forEach(submenu => {
            submenu.addEventListener('mouseover', function() {
                this.querySelector('.submenu-content').style.display = 'block';
            });
            submenu.addEventListener('mouseout', function() {
                this.querySelector('.submenu-content').style.display = 'none';
            });
        });

        // Simulação de links de imagem para os produtos (no ambiente real você colocaria URLs válidas)
        document.querySelector('.product-card:nth-child(1) img').src = 'https://via.placeholder.com/280x200/003366/FFFFFF?text=Notebook+X10';
        document.querySelector('.product-card:nth-child(2) img').src = 'https://via.placeholder.com/280x200/007bff/FFFFFF?text=Smartphone+Pro';
        document.querySelector('.product-card:nth-child(3) img').src = 'https://via.placeholder.com/280x200/28a745/FFFFFF?text=Headset+Gamer';
        document.querySelector('.product-card:nth-child(4) img').src = 'https://via.placeholder.com/280x200/d9534f/FFFFFF?text=Smartwatch+V3';
    </script>

</body>

</html>