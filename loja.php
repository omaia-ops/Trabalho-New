<?php
include("conecta.php");

$dados = mysqli_query($conexao, "SELECT * FROM produtos");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Zynk</title>
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">Zynk</div>
            <div class="busca container">
                <input type="text" name="campoBusca" id="campoBusca" placeholder="Buscar produto..">
                <button class="botão-busca" id="botaoBusca">🔎</button>
            </div>
            <button class="ícone-carrinho" id="abrirCarrinhoBtn">🛒 Carrinho
                <span class="contador-carrinho" id="contadorCarrinho">0</span>
            </button>
        </header>

        <div class="grade-produto" id="gradeProduto">
            <div class="grade-produto" id="gradeProduto">
                <?php
                while ($item = mysqli_fetch_array($dados)) {
                    $imagem = htmlspecialchars($item['imagem'] ?? '');
                    $descricao = nl2br(htmlspecialchars($item['descricao'] ?? ''));
                    $produto = htmlspecialchars($item['produto']);
                    $id = (int)($item['id'] ?? $item['id_produto'] ?? 0);
                    $preco = (float)$item['preco'];
                    $estoque = (int)($item['qtd'] ?? $item['estoque'] ?? 0);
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
                                data-id="<?= (int)($item['id'] ?? $item['id_produto'] ?? 0) ?>"
                                data-produto="<?= htmlspecialchars($item['produto'], ENT_QUOTES) ?>"
                                data-preco="<?= (float)$item['preco'] ?>"
                                data-estoque="<?= (int)($item['qtd'] ?? $item['estoque'] ?? 0) ?>"
                                data-imagem="<?= htmlspecialchars($item['imagem'] ?? '', ENT_QUOTES) ?>"
                                data-descricao="<?= htmlspecialchars($item['descricao'] ?? '', ENT_QUOTES) ?>">

                                Adicionar ao Carrinho
                            </button>

                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>

        <div class="overlay" id="overlay"></div>

        <div class="barra-lateral-carrinho" id="barraLateralCarrinho">
            <div class="cabecalho-carrinho">
                <h2 class="titulo-carrinho">Seu Carrinho</h2>
                <button class="fechar-carrinho" id="fecharCarrinhoBtn">X</button>
            </div>
            <div id="itensCarrinho">
                <div class="carrinho-vazio">
                    <p>Seu Carrinho está Vazio</p>
                </div>
            </div>
            <div class="total-carrinho" id="totalCarrinho" style="display:none">
                <div class="valor-total" id="valorTotal">R$ 0,00</div>
                <button class="finalizar-compra-btn" id="finalizarCompraBtn">Finalizar Compra</button>
            </div>
        </div>

        <div class="notificacao" id="notificacao">Produto Adicionado ao Carrinho!</div>

        <script>
            let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

            function formatBR(valor) {
                return 'R$ ' + valor.toFixed(2).replace('.', ',');
            }

            function salvarCarrinho() {
                localStorage.setItem('carrinho', JSON.stringify(carrinho));
            }

            function renderizarCarrinho() {
                const itensCarrinho = document.getElementById('itensCarrinho');
                const totalCarrinho = document.getElementById('totalCarrinho');
                const valorTotal = document.getElementById('valorTotal');
                const contadorCarrinho = document.getElementById('contadorCarrinho');

                if (carrinho.length === 0) {
                    itensCarrinho.innerHTML = '<div class="carrinho-vazio"><p>Seu Carrinho está Vazio</p></div>';
                    totalCarrinho.style.display = 'none';
                    contadorCarrinho.textContent = '0';
                    return;
                }

                itensCarrinho.innerHTML = '';
                let total = 0;

                carrinho.forEach(item => {
                    const subtotal = item.preco * item.qtd;
                    total += subtotal;

                    const div = document.createElement('div');
                    div.className = 'item-carrinho';
                    div.innerHTML = `
                    <div class="detalhes-item-carrinho">
                        <div class="titulo-item-carrinho">${item.produto}</div>
                        <div class="preco-item-carrinho">${formatBR(item.preco)}</div>
                        <div class="quantidade-item-carrinho">
                            <button class="botao-quantidade" data-id="${item.id}" data-action="minus">-</button>
                            <span class="exibicao-quantidade">${item.qtd}</span>
                            <button class="botao-quantidade" data-id="${item.id}" data-action="plus">+</button>
                        </div>
                        <button class="remover-item" data-id="${item.id}">Remover</button>
                    </div>
                `;
                    itensCarrinho.appendChild(div);
                });

                valorTotal.textContent = formatBR(total);
                totalCarrinho.style.display = 'block';
                contadorCarrinho.textContent = carrinho.reduce((s, i) => s + i.qtd, 0);

                itensCarrinho.querySelectorAll('.botao-quantidade').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = parseInt(btn.dataset.id);
                        const acao = btn.dataset.action;
                        alterarQtd(id, acao === 'plus' ? 1 : -1);
                    });
                });

                itensCarrinho.querySelectorAll('.remover-item').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = parseInt(btn.dataset.id);
                        removerItem(id);
                    });
                });
            }

            function adicionarAoCarrinho(btn) {
                const id = parseInt(btn.dataset.id);
                const produto = btn.dataset.produto;
                const preco = parseFloat(btn.dataset.preco);
                const estoque = parseInt(btn.dataset.estoque);

                if (!id || isNaN(id)) {
                    mostrarNotificacao('Produto inválido!');
                    return;
                }

                const existente = carrinho.find(i => i.id === id);
                const quantidadeAtual = existente ? existente.qtd : 0;

                if (quantidadeAtual + 1 > estoque) {
                    mostrarNotificacao('Estoque insuficiente para "' + produto + '"');
                    return;
                }

                if (existente) existente.qtd++;
                else carrinho.push({
                    id,
                    produto,
                    preco,
                    qtd: 1
                });

                salvarCarrinho();
                renderizarCarrinho();
                mostrarNotificacao('Produto Adicionado ao Carrinho!');
            }



            function alterarQtd(id, delta) {
                const item = carrinho.find(i => i.id === id);
                if (!item) return;
                item.qtd += delta;
                if (item.qtd <= 0) {
                    carrinho = carrinho.filter(i => i.id !== id);
                }
                salvarCarrinho();
                renderizarCarrinho();
            }

            function removerItem(id) {
                carrinho = carrinho.filter(i => i.id !== id);
                salvarCarrinho();
                renderizarCarrinho();
            }

            function mostrarNotificacao(mensagem = 'Produto Adicionado ao Carrinho!') {
                const notificacao = document.getElementById('notificacao');
                notificacao.textContent = mensagem;
                notificacao.style.display = 'block';
                setTimeout(() => {
                    notificacao.style.display = 'none';
                }, 3000);
            }

            async function finalizarCompra() {
                if (carrinho.length === 0) {
                    alert('Carrinho vazio!');
                    return;
                }

                try {
                    const resp = await fetch('checkout.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            itens: carrinho
                        })
                    });

                    if (!resp.ok) {
                        const txt = await resp.text();
                        alert('Erro no servidor:\n' + txt);
                        return;
                    }

                    const html = await resp.text();
                    carrinho = [];
                    salvarCarrinho();
                    document.open();
                    document.write(html);
                    document.close();
                } catch (err) {
                    alert('Erro de conexão: ' + err.message);
                }
            }

            // Inicialização
            document.addEventListener('DOMContentLoaded', () => {
                // Adicionar produto ao carrinho
                document.querySelectorAll('.adicionar-carrinho-btn').forEach(btn => {
                    btn.addEventListener('click', () => adicionarAoCarrinho(btn));
                });

                // Buscar produtos
                const campoBusca = document.getElementById('campoBusca');
                const botaoBusca = document.getElementById('botaoBusca');

                function buscar() {
                    const termo = campoBusca.value.trim().toLowerCase();
                    document.querySelectorAll('.cartao-produto').forEach(card => {
                        const produto = card.dataset.produto.toLowerCase();
                        card.style.display = produto.includes(termo) ? '' : 'none';
                    });
                }

                botaoBusca.addEventListener('click', buscar);
                campoBusca.addEventListener('keyup', buscar);

                // Abrir/Fechar carrinho
                document.getElementById('abrirCarrinhoBtn').addEventListener('click', () => {
                    document.getElementById('barraLateralCarrinho').classList.add('open');
                    document.getElementById('overlay').classList.add('active');
                });

                document.getElementById('fecharCarrinhoBtn').addEventListener('click', () => {
                    document.getElementById('barraLateralCarrinho').classList.remove('open');
                    document.getElementById('overlay').classList.remove('active');
                });

                document.getElementById('overlay').addEventListener('click', () => {
                    document.getElementById('barraLateralCarrinho').classList.remove('open');
                    document.getElementById('overlay').classList.remove('active');
                });

                // Finalizar compra
                document.getElementById('finalizarCompraBtn').addEventListener('click', finalizarCompra);

                // Carrega carrinho se já houver no localStorage
                renderizarCarrinho();
            });
            async function finalizarCompra() {
                if (carrinho.length === 0) {
                    alert('Carrinho vazio!');
                    return;
                }

                try {
                    const resp = await fetch('checkout.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            itens: carrinho
                        }) // Envia array de produtos
                    });

                    if (!resp.ok) {
                        const txt = await resp.text();
                        alert('Erro no servidor:\n' + txt);
                        return;
                    }

                    const html = await resp.text(); // Recebe HTML do servidor (ex: página de confirmação)
                    carrinho = []; // Limpa carrinho
                    salvarCarrinho(); // Atualiza localStorage
                    document.open(); // Substitui página atual
                    document.write(html);
                    document.close();
                } catch (err) {
                    alert('Erro de conexão: ' + err.message);
                }
            }
        </script>
</body>

</html>