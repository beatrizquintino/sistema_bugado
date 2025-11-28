<?php
// Conexão com o banco de dados
$host = "localhost";
$user = "root";
$pass = "root"; //senha adicionada
$db   = "manutencao";

$conn = mysqli_connect($host, $user, $pass, $db); //

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>