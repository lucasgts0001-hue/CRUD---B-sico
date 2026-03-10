<?php
require_once("conexao.php");
if (isset($_POST['cadastrar'])) {

    $desc = $_POST['desc'];

    $sql = "INSERT INTO grupousuario (descricao) VALUES('$desc')";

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
                <h5 class="card-title">Cadastro de Grupo</h5>
            </div>
        </div>

        <form method="post">
            <div class="mb-3">
                <label for="desc" class="form-label">Descrição</label>
                <input name="desc" type="text" class="form-control" id="desc">
            </div>
            <button name="cadastrar" type="submit" class="btn btn-primary">Cadastrar</button>
            <a type="button" class="btn btn-secondary" href="grupo-listar.php">Voltar</a>
        </form>

    </div>
</body>
</html>