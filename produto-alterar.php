<?php
require_once("conexao.php");
if (isset($_POST['salvar'])) {

    $nome = $_POST['nome'];
    $unimedida = $_POST['unimedida'];
    $preco = $_POST['preco'];

    $sql = "UPDATE produto SET nome = '$nome', unimedida = '$unimedida', preco = '$preco' WHERE id = " . $_GET['id'];

    mysqli_query($conexao, $sql);
    echo "Registro alterado com sucesso";
}

$sql = "SELECT * FROM produto WHERE id = " . $_GET['id'];
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_array($resultado);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar</title>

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
                <h5 class="card-title">Alteração de Produto</h5>
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $linha['id'] ?>">
            <div class=" mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input name="nome" type="text" class="form-control" id="nome" value="<?= $linha['nome'] ?>">
            </div>
            <div class="mb-3">
                <label for="unimedida" class="form-label">Unidade de Medida</label>
                <input name="unimedida" type="text" class="form-control" id="unimedida" value="<?= $linha['unimedida'] ?>">
            </div>
            <div class=" mb-3">
                <label for="preco" class="form-label">Preço</label>
                <input name="preco" type="text" class="form-control" id="preco" value="<?= $linha['preco'] ?>">
            </div>
            <button name="salvar" type="submit" class="btn btn-primary">Salvar</button>
            <a type="button" class="btn btn-secondary" href="produto-listar.php">Voltar</a>
        </form>
        
    </div>
</body>
</html>