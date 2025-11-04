<?php
$host="localhost";
$user="root";
$pass="";
$db="zynk";

$conexao = mysqli_connect($host,$user,$pass,$db);

if($conexao){
    echo "";
}else{
    echo "Falhou.";
}
?>