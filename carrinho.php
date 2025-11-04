<?php
include_once("conecta.php"); // Inclui a conexão e inicia a sessão

// ==================== LÓGICA PHP: MANIPULAÇÃO DO CARRINHO ====================

// Ação 1: Atualizar Quantidade
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_qtd'])) {
    $id_produto = (int)$_POST['id_produto'];
    $nova_qtd = (int)$_POST['qtd'];

    if ($nova_qtd < 1) {
        $nova_qtd = 1; // Quantidade mínima
    }

    foreach ($_SESSION['carrinho'] as $chave => &$item) {
        if ($item['id'] == $id_produto) {
            $item['qtd'] = $nova_qtd;
            break;
        }
    }
    unset($item);
}

// Ação 2: Remover Item
if (isset($_GET['remover'])) {
    $id_remover = (int)$_GET['remover'];

    foreach ($_SESSION['carrinho'] as $chave => $item) {
        if ($item['id'] == $id_remover) {
            unset($_SESSION['carrinho'][$chave]);
            // Reindexa o array
            $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
            break;
        }
    }
    header("Location: carrinho.php"); // Redireciona para evitar re-envio
    exit;
}

// Ação 3: Limpar Carrinho
if (isset($_GET['limpar'])) {
    unset($_SESSION['carrinho']);
    header("Location: carrinho.php");
    exit;
}

// ==================== CALCULO DO TOTAL DO CARRINHO ====================
$itens_carrinho = $_SESSION['carrinho'] ?? [];
$subtotal = 0;
foreach ($itens_carrinho as $item) {
    $subtotal += $item['preco'] * $item['qtd'];
}

// Supondo um valor fixo de frete (R$ 20,00)
$frete = count($itens_carrinho) > 0 ? 20.00 : 0.00;
$total_final = $subtotal + $frete;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Carrinho | Minha Loja</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos baseados nas páginas anteriores (coerência) */
        body { font-family: 'Poppins', sans-serif; background-color: #f5f7fa; margin: 0; color: #333; }
        .container { padding: 40px 4%; max-width: 1200px; margin: 0 auto; }
        a { text-decoration: none; color: #003366; }
        a:hover { color: #007bff; }
        
        /* NAVBAR (Estilo Coerente) */
        .navbar { display: flex; justify-content: space-between; align-items: center; background-color: #ffffff; padding: 10px 4%; border-bottom: 1px solid #e0e0e0; box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08); position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 24px; font-weight: 700; color: #003366; text-transform: uppercase; }
        .nav-links { display: flex; align-items: center; gap: 25px; }
        .nav-links a { font-size: 15px; font-weight: 500; padding: 10px 0; border-bottom: 2px solid transparent; }
        .nav-links .btn-register, .nav-links .btn-login { border: none; border-radius: 5px; padding: 8px 12px; color: white; margin-left: 10px; }
        .nav-links .btn-register { background-color: #28a745; }
        .nav-links .btn-login { background-color: #007bff; }
        .search-container { flex-grow: 1; max-width: 300px; margin: 0 40px; }
        .search-container input { width: 100%; padding: 8px 15px; border: 1px solid #ccc; border-radius: 25px; font-size: 14px; box-sizing: border-box;}
        .nav-icons { display: flex; align-items: center; gap: 20px; }
        .nav-icons i { font-size: 20px; color: #003366; cursor: pointer; }
        .cart-count { background: #dc3545; color: white; border-radius: 50%; padding: 2px 7px; font-size: 12px; position: relative; top: -10px; left: -5px; }

        /* HERO */
        .page-hero { background: linear-gradient(135deg, #003366, #0059b3); padding: 50px 4%; text-align: center; color: white; margin-bottom: 40px; }
        .page-hero h1 { font-size: 2.5em; margin-bottom: 5px; }

        /* LAYOUT DO CARRINHO */
        .cart-layout { display: flex; gap: 30px; }
        .cart-items { flex: 2; }
        .cart-summary { flex: 1; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); height: fit-content; }
        
        /* ITENS DO CARRINHO */
        .cart-item { display: flex; background: white; padding: 15px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); align-items: center; }
        .item-info { flex-grow: 1; margin-left: 20px; }
        .item-info h4 { margin: 0 0 5px 0; color: #003366; }
        .item-info p { margin: 0; color: #666; font-size: 0.9em; }
        .item-qty-price { display: flex; align-items: center; gap: 30px; }
        
        .quantity-form input { width: 50px; text-align: center; padding: 5px; border: 1px solid #ccc; border-radius: 5px; }
        .quantity-form button { background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; margin-left: 5px; transition: background-color 0.3s; }
        .quantity-form button:hover { background-color: #0056b3; }

        .item-price { font-weight: 600; color: #28a745; font-size: 1.1em; width: 100px; text-align: right; }
        .item-remove a { color: #dc3545; font-size: 1.2em; }
        
        /* RESUMO DO CARRINHO */
        .cart-summary h3 { color: #003366; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .summary-total { font-size: 1.4em; font-weight: 700; color: #007bff; border-top: 1px solid #ccc; padding-top: 15px; margin-top: 15px; }
        .checkout-btn { background-color: #28a745; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-weight: 600; width: 100%; margin-top: 20px; transition: background-color 0.3s; }
        .checkout-btn:hover { background-color: #1e7e34; }
        .clear-cart { text-align: right; margin-top: 20px; }
        .clear-cart a { color: #dc3545; font-weight: 500; }

        /* RESPONSIVIDADE */
        @media (max-width: 900px) {
            .cart-layout { flex-direction: column; }
            .cart-summary { order: -1; margin-bottom: 20px; }
            .item-qty-price { gap: 10px; }
        }

        /* RODAPÉ (Coerência) */
        .footer { background-color: #003366; color: #ffffff; padding: 40px 4%; border-top: 5px solid #007bff; margin-top: 50px; }
        .footer-content { display: flex; justify-content: space-between; gap: 40px; flex-wrap: wrap; }
        .footer-section h4 { font-size: 1.2em; border-bottom: 2px solid #007bff; padding-bottom: 5px; margin-bottom: 15px; }
        .footer-section a { color: #ccc; }
        .footer-bottom { text-align: center; padding-top: 20px; margin-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body>
    <?php echo $navbar_html; ?>

    <section class="page-hero">
        <h1><i class="fas fa-shopping-cart"></i> Seu Carrinho de Compras</h1>
    </section>

    <div class="container">
        <?php if (empty($itens_carrinho)): ?>
            <div class="message error" style="max-width: 600px; margin: 0 auto 30px;">
                Seu carrinho está vazio. <a href="loja.php" style="color: #721c24; text-decoration: underline;">Volte à loja</a> para adicionar produtos!
            </div>
            
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <?php foreach ($itens_carrinho as $item): ?>
                        <div class="cart-item">
                            <div style="width: 80px; height: 80px; background: #e0e0e0; border-radius: 5px;">
                                </div>
                            
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($item['nome']); ?></h4>
                                <p>Preço Unitário: R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
                            </div>

                            <div class="item-qty-price">
                                <form class="quantity-form" method="POST">
                                    <input type="hidden" name="id_produto" value="<?php echo $item['id']; ?>">
                                    <input type="number" name="qtd" value="<?php echo $item['qtd']; ?>" min="1" required>
                                    <input type="hidden" name="atualizar_qtd" value="1">
                                    <button type="submit" title="Atualizar quantidade"><i class="fas fa-sync-alt"></i></button>
                                </form>

                                <div class="item-price">
                                    R$ <?php echo number_format($item['preco'] * $item['qtd'], 2, ',', '.'); ?>
                                </div>
                            </div>
                            
                            <div class="item-remove">
                                <a href="carrinho.php?remover=<?php echo $item['id']; ?>" title="Remover item">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="clear-cart">
                        <a href="carrinho.php?limpar=true"><i class="fas fa-times-circle"></i> Limpar Carrinho</a>
                    </div>
                </div>

                <div class="cart-summary">
                    <h3>Resumo do Pedido</h3>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Frete:</span>
                        <span>R$ <?php echo number_format($frete, 2, ',', '.'); ?></span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>Total Final:</span>
                        <span>R$ <?php echo number_format($total_final, 2, ',', '.'); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="checkout-btn">
                        <i class="fas fa-credit-card"></i> Finalizar Compra
                    </a>

                    <a href="loja.php" style="display: block; text-align: center; margin-top: 15px; font-size: 0.9em;">
                        <i class="fas fa-arrow-left"></i> Continuar Comprando
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section"><h4>Minha Loja & Zynk</h4><p>Inovando no e-commerce e soluções digitais.</p></div>
            <div class="footer-section"><h4>Links</h4><ul><li><a href="servicos.php">Serviços Zynk</a></li></ul></div>
            <div class="footer-section"><h4>Ajuda</h4><ul><li><a href="faq.php">FAQ</a></li></ul></div>
            <div class="footer-section"><h4>Contato</h4><p>contato@minhaloja.com</p></div>
        </div>
        <div class="footer-bottom">&copy; 2025 Minha Loja & Zynk.</div>
    </footer>
</body>
</html>