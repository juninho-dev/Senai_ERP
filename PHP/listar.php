<?php
require_once "conexao.php";

$termoBusca = isset($_GET['busca']) ? trim($_GET['busca']) : "";

if (!empty($termoBusca)) {
    $sql = "SELECT id_produto, id_fornecedor, nome_produto, marca, preco, estoque
            FROM produtos
            WHERE nome_produto LIKE ? OR marca LIKE ?
            ORDER BY id_produto ASC";

    $comando = $conexao->prepare($sql);
    $parametro = "%" . $termoBusca . "%";
    $comando->execute([$parametro, $parametro]);
    $produtos = $comando->fetchAll(PDO::FETCH_ASSOC);

} else {
    $sql = "SELECT id_produto, id_fornecedor, nome_produto, marca, preco, estoque
            FROM produtos
            ORDER BY id_produto ASC";

    $comando = $conexao->query($sql);
    $produtos = $comando->fetchAll(PDO::FETCH_ASSOC);
}

$produtosBaixos = [];
foreach ($produtos as $produto) {
    if ((int)$produto['estoque'] < 5) {
        $produtosBaixos[] = htmlspecialchars($produto['nome_produto']) . " (" . (int)$produto['estoque'] . " un.)";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="icon" type="image/jpg" href="../IMG/erp.jpg">
</head>
<body>

    <?php require_once "../HTML/cabecalho.php"; ?>

    <main class="container">

        <?php if (!empty($produtosBaixos)): ?>
            <div class="alerta-estoque" id="alerta-estoque">
                <span>
                    <strong>Atenção:</strong> Reposição necessária para: <?= implode(", ", $produtosBaixos) ?>.
                </span>
                <button type="button" class="btn-fechar-alerta" onclick="document.getElementById('alerta-estoque').style.display='none'">
                    &times;
                </button>
            </div>
        <?php endif; ?>

        <div class="topo-pagina">
            <h1 class="titulo-produtos">PRODUTOS</h1>

            <div class="grupo-botoes">
                <a href="listarF.php" class="btn-outline">Visualizar Fornecedores</a>
                <a href="cadastrar.php" class="btn-outline">Adicionar Produto</a>
            </div>
        </div>

        <form method="GET" action="" class="form-busca">
            <input
                type="text"
                name="busca"
                placeholder="Pesquisar por nome ou marca"
                value="<?= htmlspecialchars($termoBusca) ?>"
            >
            <button type="submit" class="btn-pesquisar">Pesquisar</button>
            <?php if (!empty($termoBusca)): ?>
                <a href="listar.php" class="btn-limpar">Limpar</a>
            <?php endif; ?>
        </form>

        <div class="tabela-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOME</th>
                        <th>MARCA</th>
                        <th>PREÇO</th>
                        <th>FORNECEDOR</th>
                        <th>ESTOQUE</th>
                        <th>AÇÕES</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($produtos) > 0): ?>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= htmlspecialchars($produto['id_produto']) ?></td>
                                <td><?= htmlspecialchars($produto['nome_produto']) ?></td>
                                <td><?= htmlspecialchars($produto['marca']) ?></td>
                                <td><?= number_format($produto['preco'], 2, ',', '.') ?></td>
                                <td><?= htmlspecialchars($produto['id_fornecedor']) ?></td>
                                <td><?= htmlspecialchars($produto['estoque']) ?></td>
                                <td class="coluna-acoes">
                                    <a
                                        href="editar.php?id=<?= htmlspecialchars($produto['id_produto']) ?>"
                                        class="btn-editar"
                                    >
                                        EDITAR
                                    </a>
                                    <a
                                        href="excluir.php?id=<?= htmlspecialchars($produto['id_produto']) ?>"
                                        class="btn-excluir"
                                        onclick="return confirm('Tem certeza que deseja excluir este produto?');"
                                    >
                                        EXCLUIR
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="sem-registros">Nenhum produto encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="mensagem">
            Total de produtos encontrados: <?= count($produtos) ?>
        </p>

    </main>

    <?php require_once "../HTML/rodape.php"; ?>

</body>
</html>