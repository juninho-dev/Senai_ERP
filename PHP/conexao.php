<?php
$banco = "senai_erp";
$host = "localhost";
$usuario = "root";
$senha = "";
$porta= "3306";
try{
    $conexao = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",$usuario,$senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $erro) {
    echo'Não foi possível conectar ao banco de dados'. $erro->getMessage();
}
?>