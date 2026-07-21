<?php 
include "banco.php"; //Incluindo o arquivo de conexão com o banco de dados

$sql = "SELECT * FROM form"; //sql  listar os arquivos  do banco de dados 

$resultado = $conexao->query($sql); //Guardar na variável resultado a consulta do banco de dados

//Iremos usar um laço de repetição while (enquanto) para percorrer todos os registros do banco de dados e exibir na tela
while($cliente = $resultado-> fetch_assoc ()){ //Enquanto houver registros no banco de dados,

    echo "Nome: " . $cliente["nome"] . "<br>"; 
    echo "Cidade: " . $cliente["cidade"] . "<br>"; 
    echo "Idade: " . $cliente["idade"] . "<br>"; 
    echo "Email: " . $cliente["email"] . "<br>";
    echo "Telefone: " . $cliente["telefone"] . "<br>";
    
    echo "<a href='editar_cliente.php?id=" . $cliente["id"] . "'>Editar</a><br>"; //Criando um link para editar o cliente, passando o id do cliente como parâmetro na URL

    echo "<hr>"; //Separando os registros com uma linha horizontal
}
?>