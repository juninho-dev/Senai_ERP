<?php
require_once "conexao.php";

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $novoFornecedor = trim($_POST['id_fornecedor'] ?? '');
    $novoNome = trim($_POST['nome_produto'] ?? '');
    $novaMarca = trim($_POST['marca'] ?? '');
    $novoPreco = trim($_POST['preco'] ?? '');
    $novoEstoque = trim($_POST['estoque'] ?? '');

    if ($novoFornecedor !== "" && $novoNome !== "" && $novaMarca !== "" && $novoPreco !== "" && $novoEstoque !== "") {
        $precoFormatado = str_replace(',', '.', $novoPreco);

        try {
            $sqlUP = "UPDATE produtos
                      SET id_fornecedor = :id_fornecedor,
                          nome_produto = :nome_produto,
                          marca = :marca,
                          preco = :preco,
                          estoque = :estoque
                      WHERE id_produto = :id";
            $cmdUP = $conexao->prepare($sqlUP);
            $cmdUP->execute([
                ':id_fornecedor' => $novoFornecedor,
                ':nome_produto' => $novoNome,
                ':marca' => $novaMarca,
                ':preco' => $precoFormatado,
                ':estoque' => $novoEstoque,
                ':id' => $id
            ]);
            header("Location: listar.php");
            exit;
        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar (verifique se o ID do fornecedor existe): " . $e->getMessage();
        }
    } else {
        $mensagem = "Preencha todos os campos!";
    }
}

$idGet = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

if ($idGet > 0) {
    $sqlSel = "SELECT * FROM produtos WHERE id_produto = :id";
    $cmdSel = $conexao->prepare($sqlSel);
    $cmdSel->execute([':id' => $idGet]);
    $produto = $cmdSel->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
        die("Produto não encontrado!");
    }
} else {
    header("Location: listar.php");
    exit;
}

$fornecedores = $conexao->query("SELECT id_fornecedor, nome_fornecedor FROM fornecedor ORDER BY nome_fornecedor ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="icon" type="image/jpg" href="../IMG/erp.jpg">
</head>
<body>

    <?php require_once "../HTML/cabecalho.php"; ?>

    <main class="container">
        <div class="topo-pagina">
            <h1 class="titulo-produtos">EDITAR PRODUTO</h1>

            <div class="grupo-botoes">
                <a href="listar.php" class="btn-outline">Voltar para Produtos</a>
                <a href="listarF.php" class="btn-outline">Visualizar Fornecedores</a>
            </div>
        </div>

        <?php if (!empty($mensagem)): ?>
            <div class="alerta-estoque">
                <span><strong>Atenção:</strong> <?= htmlspecialchars($mensagem) ?></span>
            </div>
        <?php endif; ?>

        <section class="form-card">
            <form method="POST" action="editar.php?id=<?= htmlspecialchars($produto['id_produto']) ?>" class="form-cadastro">
                <input type="hidden" name="id" value="<?= htmlspecialchars($produto['id_produto']) ?>">

                <div class="campo-form">
                    <label for="id_fornecedor">Fornecedor</label>
                    <select id="id_fornecedor" name="id_fornecedor" required>
                        <?php foreach ($fornecedores as $forn): ?>
                            <option value="<?= htmlspecialchars($forn['id_fornecedor']) ?>" <?= ($forn['id_fornecedor'] == $produto['id_fornecedor']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($forn['id_fornecedor'] . " - " . $forn['nome_fornecedor']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-form">
                    <label for="nome_produto">Nome do Produto</label>
                    <input
                        type="text"
                        id="nome_produto"
                        name="nome_produto"
                        value="<?= htmlspecialchars($produto['nome_produto']) ?>"
                        required
                    >
                </div>

                <div class="campo-form">
                    <label for="marca">Marca</label>
                    <input
                        type="text"
                        id="marca"
                        name="marca"
                        value="<?= htmlspecialchars($produto['marca']) ?>"
                        required
                    >
                </div>

                <div class="campo-form">
                    <label for="preco">Preço (R$)</label>
                    <input
                        type="number"
                        step="0.01"
                        id="preco"
                        name="preco"
                        value="<?= htmlspecialchars($produto['preco']) ?>"
                        required
                    >
                </div>

                <div class="campo-form">
                    <label for="estoque">Estoque</label>
                    <input
                        type="number"
                        id="estoque"
                        name="estoque"
                        value="<?= htmlspecialchars($produto['estoque']) ?>"
                        required
                    >
                </div>

                <div class="acoes-form">
                    <button type="submit" class="btn-pesquisar">Salvar Alterações</button>
                    <a href="listar.php" class="btn-limpar">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php require_once "../HTML/rodape.php"; ?>

</body>
</html>