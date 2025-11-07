<?php
// 1. Criar conexão MySQL com mysqli
$servername = "localhost";
$username = "root";
$password = "Senai@118";
$dbname = "teste_formulario";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 2. Criar tabela "Carros"
$sql = "CREATE TABLE IF NOT EXISTS Carros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modelo VARCHAR(255),
    ano INT
)";
$conn->query($sql);

// 3. Formulário para modelo e ano
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo '
    <form method="POST">
        Modelo: <input type="text" name="modelo"><br>
        Ano: <input type="number" name="ano"><br>
        <input type="submit" value="Enviar">
    </form>
    ';
}

// 4. Receber dados via POST e 5. Inserir dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $modelo = $_POST["modelo"];
    $ano = $_POST["ano"];

    if ($modelo == "" || $ano == "" || $ano <= 0) {
        echo "Preencha os campos corretamente.<br>";
    } else {
        $sqlInsert = "INSERT INTO Carros (modelo, ano) VALUES ('$modelo', $ano)";
        if ($conn->query($sqlInsert) === TRUE) {
            echo "Carro inserido com sucesso!<br>";

            // 7. Mostrar último registro inserido
            $ultimo_id = $conn->insert_id;
            $sqlSelect = "SELECT * FROM Carros WHERE id = $ultimo_id";
            $resultado = $conn->query($sqlSelect);
            $carro = $resultado->fetch_assoc();
            echo "ID: ".$carro['id']." Modelo: ".$carro['modelo']." Ano: ".$carro['ano']."<br>";
        } else {
            echo "Erro ao inserir: " . $conn->error . "<br>";
        }
    }
}

// 8 e 9. Listar todos os carros em tabela simples
echo "<h3>Carros cadastrados</h3>";
$sqlAll = "SELECT * FROM Carros";
$result = $conn->query($sqlAll);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Modelo</th><th>Ano</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["modelo"]."</td>
                <td>".$row["ano"]."</td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum carro cadastrado.<br>";
}
echo "<h3>Carros ordenados pelo ano</h3>";
$sqlOrder = "SELECT * FROM Carros ORDER BY ano";
$resOrder = $conn->query($sqlOrder);
if ($resOrder->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Modelo</th><th>Ano</th></tr>";
    while ($row = $resOrder->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["modelo"]."</td>
                <td>".$row["ano"]."</td>
            </tr>";
    }
    echo "</table>";
}

// 14. Contar carros cadastrados
$sqlCount = "SELECT COUNT(*) AS total FROM Carros";
$resCount = $conn->query($sqlCount);
$linhaCount = $resCount->fetch_assoc();
echo "<br>Total de carros: " . $linhaCount['total'] . "<br>";
// 17. Fechar conexão
$conn->close();
?>