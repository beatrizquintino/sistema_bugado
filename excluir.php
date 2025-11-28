<?php
require_once 'conexao.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('ID não informado');
}


$id = intval($_GET['id']); //converter para número e validar

if ($id <= 0) {
    die('ID inválido');
}


$sql = "DELETE FROM clientes WHERE id = $id"; //WHERE adicionado para excluir apenas o cliente pedido


if (mysqli_query($conn, $sql)) {
    
    header('Location: index.php?success=excluido');
} else {
    echo 'Erro ao excluir: ' . mysqli_error($conn);
}

exit;
?>