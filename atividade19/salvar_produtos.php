<?php 
include "banco.php";
$nome = $_POST['nome'];
$preco = $_POST['quantidade'];
$quantidade = $_POST['preço'];

$sql = "INSERT INTO produtos (nome, quantidade, preço) 
VALUES ('$nome', $quantidade, $preco)";

if ($conexao->query($sql)) {
    echo "Dados salvos com sucesso!";
} else {
    echo "Erro ao salvar dados! ";
}

?>