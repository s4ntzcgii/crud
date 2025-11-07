<?php
// 1. Criar conexão MySQL com mysqli
$servername = "localhost";
$username = "root";
$password = "Senai@118";
$dbname = "atv";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 2. Criar tabela "Esmaltes"
$sql = "CREATE TABLE IF NOT EXISTS Esmaltes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(255),
    cor VARCHAR(255)
)";
$conn->query($sql);

// Adicionar CSS para tornar colorido
echo '<style>
    body {
        background-color: #ffe6f0; /* Fundo rosa claro */
        font-family: Arial, sans-serif;
        color: #333;
    }
    h3 {
        color: #d63384; /* Rosa escuro */
    }
    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    input[type="text"], input[type="number"] {
        padding: 8px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 200px;
    }
    input[type="submit"] {
        background-color: #ff69b4; /* Rosa vibrante */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #ff1493; /* Rosa mais escuro no hover */
    }
    table {
        border-collapse: collapse;
        width: 100%;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #ffb6c1; /* Rosa claro para cabeçalhos */
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #ffe4e1; /* Rosa muito claro no hover */
    }
    a {
        color: #d63384;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>';

// Lógica para editar: buscar dados se editando
$marca_val = '';
$cor_val = '';
$id_val = '';
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT marca, cor FROM Esmaltes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $marca_val = $row['marca'];
        $cor_val = $row['cor'];
        $id_val = $id;
    }
    $stmt->close();
}

// Lógica para deletar
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM Esmaltes WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "Esmalte deletado com sucesso!<br>";
    } else {
        echo "Erro ao deletar: " . $conn->error . "<br>";
    }
    $stmt->close();
}

// 3. Formulário para marca e cor (reutilizado para insert e update)
echo '
<form method="POST">
    <input type="hidden" name="id" value="' . $id_val . '">
    Marca: <input type="text" name="marca" value="' . $marca_val . '"><br>
    Cor: <input type="text" name="cor" value="' . $cor_val . '"><br>
    <input type="submit" value="Enviar">
</form>
';

// 4. Receber dados via POST e 5. Inserir ou atualizar dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST["marca"];
    $cor = $_POST["cor"];
    $id = $_POST["id"];

    if ($marca == "" || $cor == "") {
        echo "Preencha os campos corretamente.<br>";
    } else {
        if ($id) {
            // Update
            $stmt = $conn->prepare("UPDATE Esmaltes SET marca = ?, cor = ? WHERE id = ?");
            $stmt->bind_param("ssi", $marca, $cor, $id);
            if ($stmt->execute()) {
                echo "Esmalte atualizado com sucesso!<br>";
            } else {
                echo "Erro ao atualizar: " . $conn->error . "<br>";
            }
            $stmt->close();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO Esmaltes (marca, cor) VALUES (?, ?)");
            $stmt->bind_param("ss", $marca, $cor);
            if ($stmt->execute()) {
                echo "Esmalte inserido com sucesso!<br>";

                // 7. Mostrar último registro inserido
                $ultimo_id = $conn->insert_id;
                $stmt_select = $conn->prepare("SELECT * FROM Esmaltes WHERE id = ?");
                $stmt_select->bind_param("i", $ultimo_id);
                $stmt_select->execute();
                $result = $stmt_select->get_result();
                $esmalte = $result->fetch_assoc();
                echo "ID: " . $esmalte['id'] . " Marca: " . $esmalte['marca'] . " Cor: " . $esmalte['cor'] . "<br>";
                $stmt_select->close();
            } else {
                echo "Erro ao inserir: " . $conn->error . "<br>";
            }
            $stmt->close();
        }
    }
}

// 8 e 9. Listar todos os esmaltes em tabela simples com ações
echo "<h3>Esmaltes cadastrados</h3>";
$sqlAll = "SELECT * FROM Esmaltes";
$result = $conn->query($sqlAll);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Marca</th><th>Cor</th><th>Ações</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["marca"] . "</td>
                <td>" . $row["cor"] . "</td>
                <td><a href='?edit=" . $row["id"] . "'>Editar</a> | <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Tem certeza que deseja deletar?\")'>Deletar</a></td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum esmalte cadastrado.<br>";
}

echo "<h3>Esmaltes ordenados pela cor</h3>";
$sqlOrder = "SELECT * FROM Esmaltes ORDER BY cor";
$resOrder = $conn->query($sqlOrder);
if ($resOrder->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Marca</th><th>Cor</th><th>Ações</th></tr>";
    while ($row = $resOrder->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["marca"] . "</td>
                <td>" . $row["cor"] . "</td>
                <td><a href='?edit=" . $row["id"] . "'>Editar</a> | <a href='?delete=" . $row["id"] . "' onclick='return confirm(\"Tem certeza que deseja deletar?\")'>Deletar</a></td>
            </tr>";
    }
    echo "</table>";
}

// 14. Contar esmaltes cadastrados
$sqlCount = "SELECT COUNT(*) AS total FROM Esmaltes";
$resCount = $conn->query($sqlCount);
$linhaCount = $resCount->fetch_assoc();
echo "<br>Total de esmaltes: " . $linhaCount['total'] . "<br>";

// 17. Fechar conexão
$conn->close();
?>