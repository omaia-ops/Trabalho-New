<?php
// checkout.php

header("Content-Type: text/html; charset=utf-8");
include("conecta.php");

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!isset($data['itens']) || !is_array($data['itens'])) {
    http_response_code(400);
    echo "Requisição inválida.";
    exit;
}

$itens = $data['itens'];
$data_pedido = date("Y-m-d H:i:s");
$numero_pedido = uniqid("PED");

// Verifica e processa estoque
foreach ($itens as $item) {
    $id = (int)$item['id'];
    $produto = mysqli_real_escape_string($conexao, $item['produto']);
    $preco = (float)$item['preco'];
    $qtd = (int)$item['qtd'];

    // Busca estoque atual
    $estoqueResult = mysqli_query($conexao, "SELECT qtd FROM produtos WHERE id_produto = $id");
    if (!$estoqueResult || mysqli_num_rows($estoqueResult) === 0) {
        http_response_code(400);
        echo "Produto não encontrado: $produto";
        exit;
    }

    $row = mysqli_fetch_assoc($estoqueResult);
    $estoqueAtual = (int)$row['qtd'];

    if ($estoqueAtual < $qtd) {
        http_response_code(400);
        echo "Estoque insuficiente para o produto: $produto";
        exit;
    }

    // Salva pedido
    $query = "INSERT INTO pedidos (id_produto, nome_produto, preco, quantidade, data_pedido, numero_pedido) 
          VALUES ('$id', '$produto', '$preco', '$qtd', '$data_pedido', '$numero_pedido')";

    if (!mysqli_query($conexao, $query)) {
        http_response_code(500);
        echo "Erro ao salvar pedido: " . mysqli_error($conexao);
        exit;
    }

    // Atualiza estoque
    $novoEstoque = $estoqueAtual - $qtd;
    mysqli_query($conexao, "UPDATE produtos SET qtd = $novoEstoque WHERE id_produto = $id");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <title>Compra Realizada - zTech</title>
    <style>
        /* Reset básico */
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #f4f8fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1a1a1a;
            margin: 0;
            padding: 50px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
            padding: 20px;
        }

        h1 {
            color: #004a99;
            font-size: 2.2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.1rem;
            color: #333;
            max-width: 700px;
            margin: 0 auto 40px;
            text-align: center;
        }

        .resumo {
            background-color: #ffffff;
            border: 1px solid #cddff5;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 74, 153, 0.1);
            animation: fadeIn 0.6s ease-in-out;
            color: #333;
        }

        .resumo h2 {
            color: #004a99;
            font-size: 1.5rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #e6eef7;
            padding-bottom: 10px;
        }

        .detalhes-compra {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .resumo ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .resumo li {
            padding: 12px 16px;
            margin-bottom: 15px;
            border-left: 4px solid #0073e6;
            background-color: #f8fbff;
            border-radius: 6px;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .resumo li:hover {
            background-color: #e6f0ff;
        }

        .produto-nome {
            font-weight: 600;
            color: #004a99;
        }

        .total {
            font-size: 1.3rem;
            font-weight: 700;
            color: #004a99;
            margin-top: 30px;
            border-top: 1px solid #e6eef7;
            padding-top: 15px;
            text-align: right;
        }

        .btn-retornar {
            display: inline-block;
            margin-top: 35px;
            padding: 12px 28px;
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #004a99;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 74, 153, 0.2);
            transition: background-color 0.3s ease;
        }

        .btn-retornar:hover,
        .btn-retornar:focus {
            background-color: #0066cc;
            outline: none;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 30px 15px;
            }

            .resumo {
                padding: 20px;
            }

            h1 {
                font-size: 1.8rem;
            }

            .resumo h2 {
                font-size: 1.25rem;
            }

            .total {
                font-size: 1.1rem;
            }

            .btn-retornar {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>✅ Compra realizada com sucesso!</h1>
        <p>Obrigado por comprar na zTech. Aqui está o comprovante da sua compra:</p>

        <div class="resumo">
            <h2>Comprovante da Compra</h2>
            <div class="detalhes-compra">
                <strong>Número do Pedido:</strong> <?= $numero_pedido ?><br>
                <?php
                date_default_timezone_set('America/Sao_Paulo');
                $dataHora = date('d/m/Y H:i:s');
                echo "Data da compra: $dataHora";
                ?>
            </div>

            <ul>
                <?php
                $total = 0;
                foreach ($itens as $item) {
                    $subtotal = $item['preco'] * $item['qtd'];
                    $total += $subtotal;

                    $nome = htmlspecialchars($item['produto']);
                    $qtd = (int)$item['qtd'];
                    $preco = number_format($subtotal, 2, ',', '.');

                    echo "<li><span class='produto-nome'>{$qtd}x {$nome} — R$ {$preco}</span></li>";
                }
                ?>
            </ul>
            <div class="total">Valor Total: R$ <?= number_format($total, 2, ',', '.') ?></div>
        </div>

        <a href="index.php" class="btn-retornar">← Retornar</a>
    </div>
</body>

</html>