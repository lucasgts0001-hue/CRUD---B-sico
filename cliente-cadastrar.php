<?php
require_once("conexao.php");
if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];
    $cpfcnpj = $_POST['cpf/cnpj'];
    $tell = $_POST['tell'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $obs = $_POST['obs'];

    $sql = "INSERT INTO cliente (nome, cpfcnpj, telefone, endereco, cidade, estado, observacao) VALUES('$nome', '$cpfcnpj', '$tell', '$endereco', '$cidade', '$estado', '$obs')";

    mysqli_query($conexao, $sql);
    echo "Registro salvo com sucesso";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</head>

<body>
    <?php require_once("menu.php"); ?>
    <div class="container">
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">Cadastro de Cliente</h5>
            </div>
        </div>

        <form method="post">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input name="nome" type="text" class="form-control" id="nome">
            </div>
            <div class="mb-3">
                <label for="cpf/cnpj" class="form-label">CPF/CNPJ</label>
                <input name="cpf/cnpj" type="text" class="form-control" id="cpf/cnpj">
            </div>
            <div class="mb-3">
                <label for="tell" class="form-label">Telefone</label>
                <input name="tell" type="text" class="form-control" id="tell">
            </div>
            <div class="mb-3">
                <label for="endereco" class="form-label">Endereço</label>
                <input name="endereco" type="text" class="form-control" id="endereco">
            </div>
            <div class="mb-3">
                <label for="cidade" class="form-label">Cidade</label>
                <input name="cidade" type="text" class="form-control" id="cidade">
            </div>
            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <input name="estado" type="text" class="form-control" id="estado">
            </div>
            <div class="mb-3">
                <label for="obs" class="form-label">Observações</label>
                <input name="obs" type="text-area" class="form-control" id="obs">
            </div>
            <button name="cadastrar" type="submit" class="btn btn-primary">Cadastrar</button>
            <a type="button" class="btn btn-secondary" href="cliente-listar.php">Voltar</a>
        </form>

    </div>


</body>

</html>