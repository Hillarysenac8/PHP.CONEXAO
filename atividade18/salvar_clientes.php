<<?php 
include "banco.php";
$nome = $_POST['nome'];
$idade = $_POST['idade'];   
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade'];

$sql = "INSERT INTO form (nome, idade, email, telefone, cidade) 
VALUES ('$nome', '$idade', '$email', '$telefone', '$cidade')";  

if ($conexao->query($sql)) {
    echo "Dados salvos com sucesso!";
} else {
    echo "Erro ao salvar dados! ";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvar Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel= "stylesheet" href="./css/style.css">
</head>
<body>
    <div class="container py-5">
        <div class="mx-auto p-4 rounded-4 bg-white shadow-sm" style="max-width: 640px;">
            <h1 class="h4 mb-3">Resultado do Cadrastro</h1>
            <div class="alert <?php echo strpos ($mensagem, 'sucesso') !== false ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                <?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'utf-8'); ?>
            </div>
            <div class="d-flex gap-2 flex-column flex-sm-row">
            <a href="listar_clientes.php" class="btn btn-primary">Voltar ao Formulário</a>
            <a href="./listar_clientes.php" class="btn btn-outline-secondary">Ver clientes cadastrados</a>
            </div>
    
</body>
</html>