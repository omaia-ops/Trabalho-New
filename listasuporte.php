<?php
// Coloque seu código de conexão e consulta aqui
// include_once("conecta.php");
// $dados = mysqli_query($conexao, "SELECT * FROM suporte");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listagem de Pedidos</title>
  <style>
    /* Reset básico */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      color: #333;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
    }

    .container {
      width: 100%;
      max-width: 900px;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Título */
    .container h1 {
      text-align: center;
      color: #1a237e;
      margin-bottom: 30px;
    }

    /* --- ÁREA DE AÇÕES MODIFICADA --- */
    /* Este é o container principal para os botões e busca */
    .actions {
      display: flex;
      justify-content: space-between; /* Alinha "Voltar" à esquerda e "Busca" à direita */
      align-items: center;
      flex-wrap: wrap; /* Permite quebrar a linha em telas pequenas */
      margin-bottom: 20px; /* Espaço antes da tabela */
      gap: 15px; /* Espaço entre os itens caso quebrem a linha */
    }

    /* Estilo do botão Voltar (já existia e está bom) */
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
    
    /* --- CSS DA BARRA DE BUSCA NOVO E ORGANIZADO --- */
    .search-bar {
      display: flex; /* Alinha o input e o botão lado a lado */
    }

    .search-bar input[type="text"] {
      width: 100%;
      max-width: 400px;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-right: none; /* Remove a borda direita para grudar no botão */
      border-radius: 5px 0 0 5px;
      font-size: 14px;
      outline: none;
    }

    .search-bar button {
      background-color: #1a237e; /* Cor do tema */
      color: #fff;
      border: 1px solid #1a237e; /* Borda da mesma cor */
      padding: 10px 18px;
      border-radius: 0 5px 5px 0;
      cursor: pointer;
      font-size: 14px;
    }

    .search-bar button:hover {
      background-color: #0d1b5c; /* Cor mais escura ao passar o mouse */
    }

    /* Tabela */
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

    tbody td {
      padding: 12px 10px;
      border-bottom: 1px solid #ddd;
    }

    tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    /* Botões de ação na tabela */
    .btn {
      padding: 6px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      text-align: center;
      text-decoration: none;
      display: inline-block; /* Para o <a> se comportar como botão */
    }

    .btn.edit {
      background-color: #2196f3;
      color: white;
    }

    .btn.edit:hover {
      background-color: #1565c0;
    }

    .btn.delete {
      background-color: #e53935;
      color: white;
    }

    .btn.delete:hover {
      background-color: #b71c1c;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>📋 Listagem de Suporte</h1>

    <div class="actions">
      <a href="index.php" class="btn voltar">← Voltar</a>

      <div class="search-bar">
        <input type="text" name="campoBusca" id="campoBusca" placeholder="Buscar mensagem...">
        <button id="botaoBusca">🔎</button>
      </div>
    </div>


    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Mensagem</th>
          <th>Editar</th>
          <th>Excluir</th>
        </tr>
      </thead>
      <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM suporte");
        while ($item = mysqli_fetch_array($dados)) {
        ?>
      <tbody>
          <tr>
            <td data-label="ID"><?= $item['id'] ?></td>
            <td data-label="mensagem"><?= $item['mensagem'] ?></td>
            
            <td data-label="Editar">
              <a class="btn edit" href="editarsuporte.php?id=<?= $item['id']; ?>">✏️</a>
            </td>
            
            <td data-label="Excluir">
              <button class="btn delete" onclick="verifica('<?= $item['id']; ?>')">🗑️</button>
            </td>
          </tr>
      </tbody>
      <?php } ?>
    </table>
  </div>

  <script>
    function verifica(recid) {
      if (confirm("Você tem certeza que deseja excluir esse cadastro?")) {
        window.location = "excluirsuporte.php?id=" + recid;
      }
    }

    // --- SCRIPT DE BUSCA CORRIGIDO ---
    const campoBusca = document.getElementById('campoBusca');
    const botaoBusca = document.getElementById('botaoBusca');

    function buscar() {
      const termo = campoBusca.value.trim().toLowerCase();
      
      // Itera sobre todas as linhas (tr) do corpo da tabela (tbody)
      document.querySelectorAll('tbody tr').forEach(row => {
        // Pega o texto da célula de mensagem
        const cell = row.querySelector('td[data-label="mensagem"]');
        if (cell) {
          const cellText = cell.textContent.toLowerCase();
          // Mostra ou esconde a linha (row) se o texto incluir o termo da busca
          row.style.display = cellText.includes(termo) ? '' : 'none';
        }
      });
    }

    botaoBusca.addEventListener('click', buscar);
    campoBusca.addEventListener('keyup', buscar); // Busca enquanto digita
  </script>
</body>

</html>