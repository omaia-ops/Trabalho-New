<?php
include_once("conecta.php");
$recid = intval($_GET['id']);
mysqli_query($conexao, "DELETE FROM suporte WHERE id=$recid");

header("location:listasuporte.php");