<?php
include 'conexao.php';

// Verifica se o formulário foi enviado via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recebe os valores enviadAos no POST pelos campos "nome" e "idade"
    $nome = $_POST["nome"];
    $idade = $_POST["idade"];
    
    // Monta a consulta SQL para inserir os dados na tabela pessoa
    $sql = "INSERT INTO pessoas (nome, idade) VALUES ('$nome', $idade)";
    // Executa a consulta no banco de dados
    $conn->query($sql);

    // Mensagem de confirmação para o usuário
    echo "Dados inseridos com sucesso!<br>";

} else{
    // Caso o método não seja POST, indica dados inválidos
    echo"Dados invalidos";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Formulário simples para envio dos dados -->
<form method="POST">
    <!-- Campo para inserir o nome do usuário -->
    <!-- O atributo 'name' é importante pois define 
     o nome da variável que será enviada ao servidor -->
    Nome: <input type="text" name="nome"><br>

    <!-- Campo para inserir a idade do usuário -->
    <!-- O 'name' é usado pelo PHP para identificar o valor enviado -->
    Idade: <input type="number" name="idade"><br>

    <!-- Botão de envio do formulário -->
    <!-- Quando clicado, envia os dados dos campos para 
     o servidor usando o método POST -->
    <input type="submit" value="Adicionar">
</body>
</html>