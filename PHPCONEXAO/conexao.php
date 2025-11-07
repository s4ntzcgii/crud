<?php
//definir o endereço do servidor onde o Mysql esta rodando 
$servername = "localhost";
//nome do usuario do banco de dados Mysql
$username = "root";
//senha do usuario do banco de dados Mysql
$password = "Senai@118";
//nome do banco de dados que sera usado na conexao
$dbname = "teste_conexao";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error){
    echo "erro de conexao: <br>" . $conn->connect_error;
} else{
    echo "conexao bem-sucedida! <br>";
}




?>