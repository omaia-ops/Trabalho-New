<?php
include("conecta.php");

// Pega o ID do usuário via GET
$id = intval($_GET['id']);

// Busca os dados do usuário para pré-preencher o formulário
$sql_usuario = "SELECT * FROM usuario WHERE id_usuario = $id";
$query = $conexao->query($sql_usuario) or die($conexao->error);
$dados = $query->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Recebe os dados do formulário
  $nome = $_POST['nome'];
  $idade = $_POST['idade'];
  $cpf = $_POST['cpf'];
  $email = $_POST['email'];
  $login = $_POST['login'];
  $senha = $_POST['senha'];

  // Validação simples
  $erro = "";
  if (empty($nome)) $erro = "Preencha o nome";
  elseif (empty($idade)) $erro = "Preencha a idade";
  elseif (empty($cpf)) $erro = "Preencha o CPF";
  elseif (empty($email)) $erro = "Preencha o email";
  elseif (empty($login)) $erro = "Preencha o login";
  elseif (empty($senha)) $erro = "Preencha a senha";

  if ($erro) {
    echo "<p style='color:red;'>$erro</p>";
  } else {
    // Atualiza o usuário no banco
    $sql = "UPDATE usuario SET 
              nome = '$nome',
              idade = '$idade',
              cpf = '$cpf',
              email = '$email',
              login = '$login',
              senha = '$senha'
            WHERE id_usuario = $id";

    $atualizado = $conexao->query($sql) or die($conexao->error);

    if ($atualizado) {
      header('Location: listadecadastro.php');
      exit;
    } else {
      die("Erro ao atualizar: $sql");
    }
  }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Cadastro de Usuário</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    form h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #1a237e;
    }

    form {
      background-color: #ffffff;
      padding: 30px 40px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      font-size: 14px;
      color: #1a237e;
    }

    form input[type="text"],
    form input[type="email"],
    form input[type="number"],
    form input[type="password"],
    form input[type="tel"],
    form input[type="date"],
    form input[type="url"],
    form select {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }

    form input:focus,
    form select:focus {
      outline: none;
      border-color: #1a237e;
    }

    form select {
      background-color: #fff;
      appearance: none;
    }

    form input[type="submit"] {
      background-color: #1a237e;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    form input[type="submit"]:hover {
      background-color: #0d1b5c;
    }

    form center {
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <form method="POST" action="">
    <h1>📋 Editar Cadastro de Usuário</h1>

    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($dados['nome']) ?>">

    <label for="idade">Idade:</label>
    <input type="number" id="idade" name="idade" required value="<?= htmlspecialchars($dados['idade']) ?>">

    <label for="cpf">CPF:</label>
    <input type="text" id="cpf" name="cpf" required value="<?= htmlspecialchars($dados['cpf']) ?>">

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($dados['email']) ?>">

    <label for="login">Login:</label>
    <input type="text" id="login" name="login" required value="<?= htmlspecialchars($dados['login']) ?>">

    <label for="senha">Senha:</label>
    <input type="password" id="senha" name="senha" required value="<?= htmlspecialchars($dados['senha']) ?>">

    <input type="submit" value="Atualizar">
  </form>
</body>

</html>