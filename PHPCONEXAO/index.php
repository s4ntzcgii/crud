<?php
include 'conexao.php';

//define uma consulta SQL que seleciona
//colunas id, nome e idade da tabela pessoas
$sql = "SELECT id, nome, idade FROM pessoas";

//executa a consulta SQL usando objeto
//de conexao $conn e armazena o resultado em $result
$result = $conn-> query($sql);

$row = $result-> fetch_assoc();


?>

<!-------------------------->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mostrar dados</title>
</head>
<body>
    <p>nome: <?php echo htmlspecialchars ($row ['nome'])?> </p>
</body>
</html>