<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['usuario']) && !empty($_POST['senha'])) {
        include('conecta.php');
        $usuario = $_POST['usuario'];
        $senha = $_POST['senha'];

        $dados = mysqli_query($conexao, "SELECT * FROM `usuario` WHERE `login`='$usuario'");

        if ($item = mysqli_fetch_assoc($dados)) {
            if (password_verify($senha, $item['senha'])) {

                $_SESSION['usuario'] = $usuario;
                header("Location: cadastro.php");
                header("Location: cadatendente.php");
                exit();
            } else {
                $erro = "Usuário ou senha inválidos!";
            }
        } else {
            $erro = "Usuário ou senha inválidos!";
        }
    } else {
        $erro = "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="login.css" />
</head>

<body>
    <div class="container" style="margin-top: 10%;">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header text-center">
                        <h1>🖼️ Login do Usuário</h1>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($erro)) : ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($erro) ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="post" novalidate>
                            <div class="form-group">
                                <label for="usuario">Usuário</label>
                                <input type="text" id="usuario" name="usuario" required class="form-control"
                                    value="<?= isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : '' ?>" />
                            </div>
                            <div class="form-group">
                                <label for="senha">Senha</label>
                                <input type="password" id="senha" name="senha" required class="form-control"
                                 value="<?= isset($_POST['senha']) ? htmlspecialchars($_POST['usuario']) : '' ?>" />
                            </div>
                            <a href="index.php"><input type="submit" value="Login" class="btn btn-danger btn-block" /></a>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="cadastro.php">Cadastrar-se</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>