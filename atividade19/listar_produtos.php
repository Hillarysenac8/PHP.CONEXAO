 <?php 
 include "banco.php";
    $sql = "SELECT * FROM produtos";

    $resultado = $conexao->query($sql);

    while($produto = $resultado-> fetch_assoc ()){
        echo "Nome: " . $produto["nome"] . "<br>"; 
        echo "Preço: " . $produto["preco"] . "<br>"; 
        echo "Quantidade: " . $produto["quantidade"] . "<hr>"; 
    }
 
 
 ?>