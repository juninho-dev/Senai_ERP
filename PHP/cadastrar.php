<?php
require_once 'conexao.php';

$mensagem = '';

$fornecedores = $conexao->query("SELECT id_fornecedor, nome_fornecedor FROM fornecedor ORDER BY nome_fornecedor ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_fornecedor_digitado = trim($_POST['id_fornecedor'] ?? '');
    $nome_produto_digitado = trim($_POST['nome_produto'] ?? '');
    $marca_digitada = trim($_POST['marca'] ?? '');
    $preco_digitado = trim($_POST['preco'] ?? '');
    $estoque_digitado = trim($_POST['estoque'] ?? '');

    if (
        $id_fornecedor_digitado === '' ||
        $nome_produto_digitado === '' ||
        $marca_digitada === '' ||
        $preco_digitado === '' ||
        $estoque_digitado === ''
    ) {
        $mensagem = 'Preencha todos os campos do formulário.';
    } else {
        $preco_formatado = str_replace(',', '.', $preco_digitado);

        try {
            $sql = 'INSERT INTO produtos (id_fornecedor, nome_produto, marca, preco, estoque) VALUES (?, ?, ?, ?, ?)';
            $comando = $conexao->prepare($sql);
            $comando->execute([
                $id_fornecedor_digitado,
                $nome_produto_digitado,
                $marca_digitada,
                $preco_formatado,
                $estoque_digitado
            ]);
            header("Location: listar.php");
            exit;
        } catch (PDOException $erro) {
            $mensagem = 'Não foi possível cadastrar o produto: ' . $erro->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="icon" type="image/jpg" href="../IMG/erp.jpg">
</head>
<body>

    <?php require_once "../HTML/cabecalho.php"; ?>

    <main class="container">
        <div class="topo-pagina">
            <h1 class="titulo-produtos">CADASTRAR PRODUTO</h1>

            <div class="grupo-botoes">
                <a href="listar.php" class="btn-outline">Voltar para Produtos</a>
                <a href="listarF.php" class="btn-outline">Visualizar Fornecedores</a>
            </div>
        </div>

        <?php if ($mensagem !== ''): ?>
            <div class="alerta-estoque" id="alerta-estoque">
                <span><strong>Atenção:</strong> <?= htmlspecialchars($mensagem) ?></span>
                <button type="button" class="btn-fechar-alerta" onclick="document.getElementById('alerta-estoque').style.display='none'">
                    &times;
                </button>
            </div>
        <?php endif; ?>

        <section class="form-card">
            <form method="POST" class="form-cadastro">
                <div class="campo-form">
                    <label for="id_fornecedor">Fornecedor</label>
                    <select id="id_fornecedor" name="id_fornecedor" required>
                        <option value="">Selecione um fornecedor</option>
                        <?php foreach ($fornecedores as $forn): ?>
                            <option value="<?= htmlspecialchars($forn['id_fornecedor']) ?>" <?= (($_POST['id_fornecedor'] ?? '') == $forn['id_fornecedor']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($forn['nome_fornecedor']) ?>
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
                        placeholder="Ex: Teclado Mecânico"
                        value="<?= htmlspecialchars($_POST['nome_produto'] ?? '') ?>"
                    >
                </div>

                <div class="campo-form">
                    <label for="marca">Marca</label>
                    <input
                        type="text"
                        id="marca"
                        name="marca"
                        placeholder="Ex: Logitech"
                        value="<?= htmlspecialchars($_POST['marca'] ?? '') ?>"
                    >
                </div>

                <div class="campo-form">
                    <label for="preco">Preço (R$)</label>
                    <input
                        type="text"
                        id="preco"
                        name="preco"
                        placeholder="Ex: 350,00"
                        value="<?= htmlspecialchars($_POST['preco'] ?? '') ?>"
                    >
                </div>

                <div class="campo-form">
                    <label for="estoque">Estoque</label>
                    <input
                        type="number"
                        id="estoque"
                        name="estoque"
                        placeholder="Ex: 10"
                        value="<?= htmlspecialchars($_POST['estoque'] ?? '') ?>"
                    >
                </div>

                <div class="acoes-form">
                    <button type="submit" class="btn-pesquisar">Cadastrar</button>
                    <a href="listar.php" class="btn-limpar">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php require_once "../HTML/rodape.php"; ?>

</body>
</html>