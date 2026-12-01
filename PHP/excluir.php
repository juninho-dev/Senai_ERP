<?php
require_once "conexao.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $sql = "DELETE FROM produtos WHERE id_produto = :id";
        $comando = $conexao->prepare($sql);
        $comando->execute([':id' => $id]);
        
        header("Location: listar.php");
        exit;
    } catch (PDOException $erro) {
        echo "Erro ao excluir: " . $erro->getMessage();
    }
} else {
    header("Location: listar.php");
    exit;
}
?>