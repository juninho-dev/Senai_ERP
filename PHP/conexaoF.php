<?php
$host = "localhost";
$user = "root";
$senha = "";
$banco = "senai_erp";

try {
    $conexao = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $user, $senha);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>