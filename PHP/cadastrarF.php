
<?php
require_once 'conexaoF.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome     = trim($_POST['nome_fornecedor'] ?? '');
    $endereco = trim($_POST['endereco_fornecedor'] ?? '');
    $cnpj     = trim($_POST['cnpj_fornecedor'] ?? '');
    $telefone = trim($_POST['telefone_fornecedor'] ?? '');
    $email    = trim($_POST['email_fornecedor'] ?? '');

    if (!empty($nome) && !empty($cnpj)) {
        try {
            $sql = "INSERT INTO fornecedor (nome_fornecedor, endereco_fornecedor, cnpj_fornecedor, telefone_fornecedor, email_fornecedor)
                    VALUES (:nome, :endereco, :cnpj, :telefone, :email)";

            $comando = $conexao->prepare($sql);
            $comando->execute([
                ':nome'     => $nome,
                ':endereco' => !empty($endereco) ? $endereco : null,
                ':cnpj'     => $cnpj,
                ':telefone' => !empty($telefone) ? $telefone : null,
                ':email'    => !empty($email) ? $email : null
            ]);

            $mensagem = "Fornecedor registrado com sucesso!";
        } catch (PDOException $erro) {
            $mensagem = "Erro ao registrar fornecedor: " . $erro->getMessage();
        }
    } else {
        $mensagem = "Os campos nome e CNPJ são obrigatórios!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Fornecedor</title>
    <link rel="icon" type="image/png" href="../IMG/logo-senai.png">
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

    <?php require_once "../HTML/cabecalho.php"; ?>

    <main class="container">
        <div class="topo-pagina">
            <h1 class="titulo-produtos">NOVO FORNECEDOR</h1>

            <div class="grupo-botoes">
                <a href="listarF.php" class="btn-outline">Ver Lista de Fornecedores</a>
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

        <section class="form-card">
            <form method="POST" action="" class="form-cadastro">
                <div class="campo-form">
                    <label for="nome_fornecedor">Nome do Fornecedor</label>
                    <input
                        type="text"
                        id="nome_fornecedor"
                        name="nome_fornecedor"
                        placeholder="Ex: Distribuidora Silva Ltda"
                        value="<?= htmlspecialchars($_POST['nome_fornecedor'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="campo-form">
                    <label for="endereco_fornecedor">Endereço</label>
                    <input
                        type="text"
                        id="endereco_fornecedor"
                        name="endereco_fornecedor"
                        placeholder="Ex: Rua das Flores, 450"
                        value="<?= htmlspecialchars($_POST['endereco_fornecedor'] ?? '') ?>"
                    >
                </div>

                <div class="campo-form">
                    <label for="cnpj_fornecedor">CNPJ</label>
                    <input
                        type="text"
                        id="cnpj_fornecedor"
                        name="cnpj_fornecedor"
                        placeholder="Ex: 12.345.678/0001-90"
                        value="<?= htmlspecialchars($_POST['cnpj_fornecedor'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="campo-form">
                    <label for="telefone_fornecedor">Telefone</label>
                    <input
                        type="text"
                        id="telefone_fornecedor"
                        name="telefone_fornecedor"
                        placeholder="Ex: (11) 98765-4321"
                        value="<?= htmlspecialchars($_POST['telefone_fornecedor'] ?? '') ?>"
                    >
                </div>

                <div class="campo-form">
                    <label for="email_fornecedor">E-mail</label>
                    <input
                        type="email"
                        id="email_fornecedor"
                        name="email_fornecedor"
                        placeholder="Ex: contato@fornecedor.com.br"
                        value="<?= htmlspecialchars($_POST['email_fornecedor'] ?? '') ?>"
                    >
                </div>

                <div class="acoes-form">
                    <button type="submit" class="btn-pesquisar">Registrar Fornecedor</button>
                    <a href="listarF.php" class="btn-limpar">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <?php require_once "../HTML/rodape.php"; ?>

</body>
</html>

```