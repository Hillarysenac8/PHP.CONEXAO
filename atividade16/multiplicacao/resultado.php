<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
</head>

<body class="p-5">
    <h1>Resultado da Multiplicação</h1>
    <?php
     include_once '../conexao.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
        $numero1 = ($_POST['numero1']) ? (int)$_POST['numero1'] : 0;
        $numero2 = ($_POST['numero2']) ? (int)$_POST['numero2'] : 0;
        $resultado = $numero1 * $numero2;

    $stmt = $conexao->prepare("INSERT INTO multiplicacao (numero1, numero2, resultado) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $numero1, $numero2, $resultado);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success mt-3">';
        echo "A multiplicação de $numero1 e $numero2 é: $resultado";
        echo '</div>';
    } else {
        echo "<div class='alert alert-danger mt-3'>";
    }
    ?>
    <br>
    <a href="./ind.php" class="btn btn-primary mt-3">Voltar</a>

</body>

</html>