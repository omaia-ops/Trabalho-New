<?php
include("conecta.php");
$nome=$_POST['nome'];
$sobrenome=$_POST['sobrenome'];
$idade=$_POST['idade'];
$cpf=$_POST['cpf'];
$telefone=$_POST['telefone'];
$email=$_POST['email'];

mysqli_query($conexao,"INSERT INTO `clientes`(`id_cliente`, `nome`, `sobrenome`, `idade`, `cpf`, `telefone`,`email`) VALUES (default, '$nome','$sobrenome','$idade','$cpf','$telefone','$email')");

if($_POST){
header("location:cadastrocli.php");
}
?>