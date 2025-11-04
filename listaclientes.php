<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listagem de Pedidos</title>
  <style>
    /* Reset e base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      color: #333;
      padding: 20px;
    }

    .container {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      overflow-x: auto;
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #1a237e;
    }

    .btn.voltar {
      background-color: #1a237e;
      color: #fff;
      padding: 10px 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      margin-bottom: 20px;
      display: inline-block;
      text-decoration: none;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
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
      vertical-align: top;
      word-break: break-word;
    }

    tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .btn {
      padding: 6px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      text-align: center;
      text-decoration: none;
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

    @media (max-width: 768px) {
      table {
        font-size: 13px;
      }

      thead {
        display: none;
      }

      tbody td {
        display: block;
        width: 100%;
      }

      tbody tr {
        margin-bottom: 20px;
        display: block;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 10px;
        background-color: #fff;
      }

      tbody td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #1a237e;
      }

      .btn {
        display: inline-block;
        margin-top: 10px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>📋 Listagem de Cadastros</h1>

    <a href="index.php" class="btn voltar">← Voltar</a>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Idade</th>
          <th>CPF</th>
          <th>E-mail</th>
          <th>Login</th>
          <th>Senha</th>
          <th colspan="2">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM usuario");
        while ($item = mysqli_fetch_array($dados)) {
        ?>
          <tr>
            <td data-label="ID"><?= $item['id_usuario'] ?></td>
            <td data-label="Nome"><?= $item['nome'] ?></td>
            <td data-label="Idade"><?= $item['idade'] ?></td>
            <td data-label="CPF"><?= $item['cpf'] ?></td>
            <td data-label="E-mail"><?= $item['email'] ?></td>
            <td data-label="Login"><?= $item['login'] ?></td>
            <td data-label="Senha"><?= $item['senha'] ?></td>
            <td data-label="Editar">
              <a class="btn edit" href="editarclientes.php?id=<?= $item['id_usuario']; ?>">✏️</a>
            </td>
            <td data-label="Excluir">
              <button class="btn delete" onclick="verifica('<?= $item['id_usuario']; ?>')">🗑️</button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
    function verifica(recid) {
      if (confirm("Você tem certeza que deseja excluir esse cadastro?")) {
        window.location = "excluirclientes.php?id=" + recid;
      }
    }
  </script>
</body>

</html>