<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesquisa de Pedidos</title>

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

    /* Botão voltar */
    .btn.voltar {
      background-color: #1a237e;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      margin-bottom: 20px;
      display: block;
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

    /* Botões de ação */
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

    /* Input de busca */
    form {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      justify-content: center;
    }

    input[type="text"] {
      padding: 8px 12px;
      font-size: 15px;
      border-radius: 5px;
      border: 1px solid #ccc;
      width: 60%;
    }

    button[type="submit"] {
      background-color: #1a237e;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 5px;
      font-size: 15px;
      cursor: pointer;
    }

    button[type="submit"]:hover {
      background-color: #0d133d;
    }

    .msg {
      text-align: center;
      padding: 20px;
      font-style: italic;
      color: #666;
    }
  </style>

</head>
<body>
  <div class="container">
    <h1>Pesquisa de Pedidos</h1>

    <form method="GET">
      <input type="text" name="busca" value="<?php if (isset($_GET['busca'])) echo htmlspecialchars($_GET['busca']); ?>" placeholder="Digite sua pesquisa...">
      <button type="submit">&#128269; Pesquisar</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>Id</th>
          <th>Mensagem</th>
          <th colspan="2">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include_once("conecta.php");

        if (isset($_GET['busca']) && !empty(trim($_GET['busca']))) {
          $pesquisa = mysqli_real_escape_string($conexao, $_GET['busca']);
          $sql = "SELECT * FROM suporte 
                  WHERE id LIKE '%$pesquisa%'
                  OR nome LIKE '%$pesquisa%'";
        } else {
          $sql = "SELECT * FROM pedidos";
        }

        $query = mysqli_query($conexao, $sql) or die("Erro na consulta: " . mysqli_error($conexao));

        if (mysqli_num_rows($query) > 0) {
          while ($item = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
              <td><?= $item['id'] ?></td>
              <td><?= $item['mensagem'] ?></td>
              <td><a class="btn edit" href="editarsuporte.php?id=<?= $item['id_pedido']; ?>">✏️ Editar</a></td>
              <td><a class="btn delete" href="#" onclick="verifica('<?= $item['id_pedido']; ?>')">🗑️ Excluir</a></td>
            </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='6' class='msg'>Nenhum pedido encontrado.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <a href="lista_pedidos.php" button class="btn voltar" onclick="voltar()">⬅ Voltar</button></a>
  </div>

  <script>
    function voltar() {
      window.location = "index.php";
    }

    function verifica(id) {
      if (confirm("Você tem certeza que deseja excluir este pedido?")) {
        window.location = "excluirsuporte.php?id=" + id;
      }
    }
  </script>
</body>
</html>
