<?php
include("conecta.php");
$nome=$_POST['nome'];
$usuario=$_POST['usuario'];
$idade=$_POST['idade'];
$senha=$_POST['senha'];
$cpf=$_POST['cpf'];
$telefone=$_POST['telefone'];
$email=$_POST['email'];

mysqli_query($conexao,"INSERT INTO `cliente`(`id_cliente`, `nome`, `usuario`, `idade`, `senha`, `cpf`, `telefone`,`email`) VALUES (default, '$nome','$usuario','$idade','$senha','$cpf','$telefone','$email')");

if($_POST){
header("location:cadastro.php");
}
?>