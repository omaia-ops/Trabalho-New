<?php
include("conecta.php");
$nome=$_POST['nome'];
$idade=$_POST['idade'];
$senha=$_POST['senha'];
$cpf=$_POST['cpf'];
$telefone=$_POST['telefone'];
$email=$_POST['email'];

mysqli_query($conexao,"INSERT INTO `atendentes`(`id_atendente`, `nome`, `idade`, `senha`, `cpf`, `telefone`,`email`) VALUES (default, '$nome','$idade','$senha','$cpf','$telefone','$email')");

if($_POST){
header("location:cadatendente.php");
}
?>