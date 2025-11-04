<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro do Usuário</title>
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
    <h1>📖 Cadastro do Usuário</h1>

    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required>

    <label for="text">Idade:</label>
    <input type="number" id="idade" name="idade" required><br>

    <label for="cpf">CPF:</label>
    <input type="text" id="cpf" name="cpf" required>

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" required>

    <label for="login">Login:</label>
    <input type="text" id="login" name="login" required>

    <label for="senha">Senha:</label>
    <input type="password" id="senha" name="senha" required>

    <center>
      <input type="submit" value="Registrar" name="Registrar">
    </center>
  </form>
  
<input type="submit" value="Login" name="Login" onclick="login()">

  <?php
    include ('conecta.php');

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        @$nome = $_POST['nome'];
        @$idade = $_POST['idade'];
        @$cpf = $_POST['cpf'];
        @$email = $_POST['email'];
        @$login = $_POST['login'];
        @$senha = $_POST['senha'];
        $hash = password_hash($senha, PASSWORD_DEFAULT);

        mysqli_query($conexao, "INSERT INTO `usuario`(`id_usuario`, `nome`, `idade`, `cpf`, `email`, `login`, `senha`) VALUES (default, '$nome','$idade','$cpf','$email','$login','$hash')");

        header("location:login.php");
        exit;
    }
  ?>
  
</body>
</html>

<script>
 function login(){
   window.location = "login.php";
 }
  </script>
