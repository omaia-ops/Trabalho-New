<?php
// *** CORREÇÃO 1: Descomentei seu código de conexão ***
include_once("conecta.php");

// *** CORREÇÃO 2: A consulta agora busca da tabela 'pedidos' ***
$dados = mysqli_query($conexao, "SELECT * FROM pedidos");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Listagem de Pedidos</title>
    <style>
        /* Seu CSS (está ótimo) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .container h1 {
            text-align: center;
            color: #1a237e;
            margin-bottom: 30px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
            gap: 15px;
        }

        .btn.voltar {
            background-color: #1a237e;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .search-bar {
            display: flex;
        }

        .search-bar input[type="text"] {
            width: 100%;
            max-width: 300px;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-right: none;
            border-radius: 5px 0 0 5px;
            font-size: 14px;
            outline: none;
        }

        .search-bar button {
            background-color: #1a237e;
            color: #fff;
            border: 1px solid #1a237e;
            padding: 10px 18px;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background-color: #1a237e;
            color: white;
            padding: 12px 10px;
            font-size: 15px;
            text-align: left;
        }

        thead th:nth-last-child(1),
        thead th:nth-last-child(2) {
            text-align: center;
        }

        tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        tbody td:nth-last-child(1),
        tbody td:nth-last-child(2) {
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .btn.edit {
            background-color: #2196f3;
            color: white;
        }

        .btn.delete {
            background-color: #e53935;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>📋 Listagem de Pedidos</h1>

        <div class="actions">
            <a href="index.php" class="btn voltar">← Voltar</a>
            <div class="search-bar">
                <input type="text" name="campoBusca" id="campoBusca" placeholder="Buscar...">
                <button id="botaoBusca">🔎</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Quantidade</th>
                    <th>Nome Produto</th>
                    <th>Preço</th>
                    <th>Numero Pedido</th>
                    <th>Excluir</th>
                </tr>
            </thead>

            <tbody id="tabela-pedidos">
                <?php
                // O loop while só deve gerar as linhas <tr>
                while ($item = mysqli_fetch_array($dados)) {
                ?>
                    <tr>
                        <td><?= $item['id'] ?></td>
                        <td><?= $item['quantidade'] ?></td>
                        <td><?= $item['nome_produto'] ?></td>
                        <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                        <td><?= $item['numero_pedido'] ?></td>
                        <td data-label="Excluir">
                            <button class="btn delete" onclick="verifica('<?= $item['id']; ?>', 'excluirpedidos.php')">🗑️</button>
                        </td>
                    </tr>
                <?php
                } // Fim do loop while 
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // *** MODIFICAÇÃO BÔNUS ***
        // Passei o nome da página de exclusão como parâmetro
        // para que você possa reutilizar a função 'verifica'
        function verifica(recid, paginaExclusao) {
            // Se a página não for informada, usa a padrão 'excluirsuporte.php'
            const url = paginaExclusao || 'excluirsuporte.php';
            if (confirm("Você tem certeza que deseja excluir esse cadastro?")) {
                window.location = url + "?id=" + recid;
            }
        }

        // --- SCRIPT DE BUSCA (Já estava correto) ---
        const campoBusca = document.getElementById('campoBusca');
        const botaoBusca = document.getElementById('botaoBusca');
        const corpoTabela = document.getElementById('tabela-pedidos');

        function buscar() {
            const termo = campoBusca.value.trim().toLowerCase();
            corpoTabela.querySelectorAll('tr').forEach(row => {
                const rowText = row.textContent.toLowerCase();
                row.style.display = rowText.includes(termo) ? '' : 'none';
            });
        }

        botaoBusca.addEventListener('click', buscar);
        campoBusca.addEventListener('input', buscar);
    </script>
</body>

</html>