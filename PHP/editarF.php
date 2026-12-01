<?php
require_once 'conexaoF.php';

$mensagem = "";
$id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $nome     = trim($_POST['nome_fornecedor'] ?? '');
    $endereco = trim($_POST['endereco_fornecedor'] ?? '');
    $cnpj     = trim($_POST['cnpj_fornecedor'] ?? '');
    $telefone = trim($_POST['telefone_fornecedor'] ?? '');
    $email    = trim($_POST['email_fornecedor'] ?? '');

    if (!empty($nome) && !empty($cnpj)) {
        try {
            $sql = "UPDATE fornecedor
                    SET nome_fornecedor = :nome,
                        endereco_fornecedor = :endereco,
                        cnpj_fornecedor = :cnpj,
                        telefone_fornecedor = :telefone,
                        email_fornecedor = :email
                    WHERE id_fornecedor = :id";

            $comando = $conexao->prepare($sql);
            $comando->execute([
                ':nome'     => $nome,
                ':endereco' => $endereco,
                ':cnpj'     => $cnpj,
                ':telefone' => $telefone,
                ':email'    => $email,
                ':id'       => $id
            ]);

            $mensagem = "Fornecedor atualizado com sucesso!";
        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar: " . $e->getMessage();
        }
    } else {
        $mensagem = "Os campos nome e CNPJ são obrigatórios!";
    }
}

$fornecedor = null;
if ($id > 0) {
    try {
        $stmt = $conexao->prepare("SELECT * FROM fornecedor WHERE id_fornecedor = :id");
        $stmt->execute([':id' => $id]);
        $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $fornecedor = null;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Fornecedor</title>
    <link rel="icon" type="image/png" href="../IMG/logo-senai.png">
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

    <?php require_once "../HTML/cabecalho.php"; ?>

    <main class="container">
        <div class="topo-pagina">
            <h1 class="titulo-produtos">EDITAR FORNECEDOR</h1>

            <div class="grupo-botoes">
                <a href="listarF.php" class="btn-outline">Voltar para Fornecedores</a>
                <a href="listar.php" class="btn-outline">Visualizar Produtos</a>
            </div>
        </div>

        <?php if (!empty($mensagem)): ?>
            <div class="alerta-estoque" id="alerta-estoque">
                <span><?= htmlspecialchars($mensagem) ?></span>
                <button type="button" class="btn-fechar-alerta" onclick="document.getElementById('alerta-estoque').style.display='none'">
                    &times;
                </button>
            </div>
        <?php endif; ?>

        <?php if ($fornecedor): ?>
            <section class="form-card">
                <form method="POST" action="editarF.php?id=<?= htmlspecialchars($fornecedor['id_fornecedor']) ?>" class="form-cadastro">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($fornecedor['id_fornecedor']) ?>">

                    <div class="campo-form">
                        <label for="nome_fornecedor">Nome do Fornecedor</label>
                        <input
                            type="text"
                            id="nome_fornecedor"
                            name="nome_fornecedor"
                            value="<?= htmlspecialchars($fornecedor['nome_fornecedor']) ?>"
                            required
                        >
                    </div>

                    <div class="campo-form">
                        <label for="endereco_fornecedor">Endereço</label>
                        <input
                            type="text"
                            id="endereco_fornecedor"
                            name="endereco_fornecedor"
                            value="<?= htmlspecialchars($fornecedor['endereco_fornecedor'] ?? '') ?>"
                        >
                    </div>

                    <div class="campo-form">
                        <label for="cnpj_fornecedor">CNPJ</label>
                        <input
                            type="text"
                            id="cnpj_fornecedor"
                            name="cnpj_fornecedor"
                            value="<?= htmlspecialchars($fornecedor['cnpj_fornecedor']) ?>"
                            required
                        >
                    </div>

                    <div class="campo-form">
                        <label for="telefone_fornecedor">Telefone</label>
                        <input
                            type="text"
                            id="telefone_fornecedor"
                            name="telefone_fornecedor"
                            value="<?= htmlspecialchars($fornecedor['telefone_fornecedor'] ?? '') ?>"
                        >
                    </div>

                    <div class="campo-form">
                        <label for="email_fornecedor">E-mail</label>
                        <input
                            type="email"
                            id="email_fornecedor"
                            name="email_fornecedor"
                            value="<?= htmlspecialchars($fornecedor['email_fornecedor'] ?? '') ?>"
                        >
                    </div>

                    <div class="acoes-form">
                        <button type="submit" class="btn-pesquisar">Salvar Alterações</button>
                        <a href="listarF.php" class="btn-limpar">Cancelar</a>
                    </div>
                </form>
            </section>
        <?php else: ?>
            <div class="tabela-wrapper">
                <p class="sem-registros">Fornecedor não encontrado.</p>
            </div>
        <?php endif; ?>
    </main>

    <?php require_once "../HTML/rodape.php"; ?>

</body>
</html>

```