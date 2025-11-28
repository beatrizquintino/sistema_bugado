<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = (int)$_GET['id']; //int adicionado

$sql = "SELECT * FROM clientes WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 0) { //verifica se o usuário existe
    die('Cliente não encontrado');
}

$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $cpf = mysqli_real_escape_string($conn, $_POST['cpf']);


    $sql_update = "UPDATE clientes SET cpf = '$cpf', nome = '$nome' WHERE id = $id"; //CPF e nome estavam trocados
    mysqli_query($conn, $sql_update);

    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar</h1>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo $row['nome']; ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo $row['cpf']; ?>"></label><br><br>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>
