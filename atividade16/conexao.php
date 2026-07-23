<<?php 
$host = "localhost";
$usuario = "root";
$senha = "senac";
$banco = "db_php16";
$porta = 3307;

$conexao = new mysqli($host, $usuario, $senha, $banco, $porta);

if ($conexao->connect_error) {
    die("Erro ao conectar: com o banco de dados: " . $conexao->connect_error);
}
?>