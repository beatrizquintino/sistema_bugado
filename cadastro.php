<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf']; //; adicionado

    $verifica = mysqli_query($conn, "SELECT cpf FROM clientes WHERE cpf = '$cpf'");

    if (mysqli_num_rows($verifica) > 0) { //verificação de CPF duplicado adicionada
        echo "Este CPF já está cadastrado!";
        exit;
    }

    $sql = "INSERT INTO clientes (nome, cpf) VALUES ('$nome', '$cpf')"; //parênteses desnecessários removido
    if (mysqli_query($conn, $sql)) { // Adcionado feedback de sucesso ou erro
        echo "<script>alert('✔️ Cliente cadastrado com sucesso!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Ocorreu um erro ao cadastrar!'); window.location='cadastro.php';</script>";
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf"></label><br><br>
    <button type="submit">Salvar</button> <!-- type adicionado -->
  </form>

  <p><a href="index.php">Voltar</a></p> <!-- corrigido -->
</body>
</html>
