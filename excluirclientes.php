<?php
include_once("conecta.php");
$recid = intval($_GET['id']);
mysqli_query($conexao, "DELETE FROM usuario WHERE id_usuario=$recid");

header("location:listaclientes.php");