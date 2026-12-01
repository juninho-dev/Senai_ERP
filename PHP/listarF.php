<?php
require_once "conexaoF.php";

$termoBusca = isset($_GET['busca']) ? trim($_GET['busca']) : "";

if (!empty($termoBusca)) {
    $sql = "SELECT id_fornecedor, nome_fornecedor, endereco_fornecedor, cnpj_fornecedor, telefone_fornecedor, email_fornecedor
            FROM fornecedor
            WHERE nome_fornecedor LIKE ? OR endereco_fornecedor LIKE ?
            ORDER BY id_fornecedor ASC";

    $comando = $conexao->prepare($sql);
    $parametro = "%" . $termoBusca . "%";
    $comando->execute([$parametro, $parametro]);
    $fornecedores = $comando->fetchAll(PDO::FETCH_ASSOC);

} else {
    $sql = "SELECT id_fornecedor, nome_fornecedor, endereco_fornecedor, cnpj_fornecedor, telefone_fornecedor, email_fornecedor
            FROM fornecedor
            ORDER BY id_fornecedor ASC";

    $comando = $conexao->query($sql);
    $fornecedores = $comando->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Fornecedores</title>
    <link rel="icon" type="image/png" href="../IMG/logo-senai.png">
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <?php require_once "../HTML/cabecalho.php"; ?>

    <main class="container">

        <div class="topo-pagina">
            <h1 class="titulo-produtos">FORNECEDORES</h1>

            <div class="grupo-botoes">
                <a href="listar.php" class="btn-outline">Visualizar Produtos</a>
                <a href="cadastrarF.php" class="btn-outline">Cadastrar Fornecedor</a>
            </div>
        </div>

        <form method="GET" action="" class="form-busca">
            <input
                type="text"
                name="busca"
                placeholder="Pesquisar por nome ou endereço"
                value="<?= htmlspecialchars($termoBusca) ?>"
            >
            <button type="submit" class="btn-pesquisar">Pesquisar</button>
            <?php if (!empty($termoBusca)): ?>
                <a href="listarF.php" class="btn-limpar">Limpar</a>
            <?php endif; ?>
        </form>

        <div class="tabela-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOME</th>
                        <th>ENDEREÇO</th>
                        <th>CNPJ</th>
                        <th>TELEFONE</th>
                        <th>EMAIL</th>
                        <th>AÇÕES</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($fornecedores) > 0): ?>

                        <?php foreach ($fornecedores as $fornecedor): ?>
                            <tr>
                                <td><?= htmlspecialchars($fornecedor['id_fornecedor']) ?></td>
                                <td><?= htmlspecialchars($fornecedor['nome_fornecedor']) ?></td>
                                <td><?= htmlspecialchars($fornecedor['endereco_fornecedor']) ?></td>
                                <td><?= htmlspecialchars($fornecedor['cnpj_fornecedor']) ?></td>
                                <td><?= htmlspecialchars($fornecedor['telefone_fornecedor']) ?></td>
                                <td><?= htmlspecialchars($fornecedor['email_fornecedor']) ?></td>
                                <td class="coluna-acoes">
                                    <a 
                                        href="editarF.php?id=<?= htmlspecialchars($fornecedor['id_fornecedor']) ?>" 
                                        class="btn-editar"
                                    >
                                        EDITAR
                                    </a>
                                    <a 
                                        href="excluir.php?id=<?= htmlspecialchars($fornecedor['id_fornecedor']) ?>" 
                                        class="btn-excluir"
                                        onclick="return confirm('Tem certeza que deseja excluir este fornecedor?');"
                                    >
                                        EXCLUIR
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="sem-registros">Nenhum fornecedor encontrado.</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="mensagem">
            Total de fornecedores encontrados: <?= count($fornecedores) ?>
        </p>

    </main>

    <?php require_once "../HTML/rodape.php"; ?>

</body>
</html>