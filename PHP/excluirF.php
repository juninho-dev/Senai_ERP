<?php
require_once 'conexaoF.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $id = intval($id);
    
    $sql = "DELETE FROM fornecedor WHERE id_fornecedor = :id";
    $comando = $conexao->prepare($sql);
    $comando->execute([':id' => $id]);
}

header("Location: listar.php");
exit;
?>