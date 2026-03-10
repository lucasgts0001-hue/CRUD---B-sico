<?php
require_once("conexao.php");
if (isset($_POST['cadastrar'])) {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "INSERT INTO usuario (nome, email, senha) VALUES('$nome', '$email', '$senha')";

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
                <h5 class="card-title">Cadastro de Usuário</h5>
            </div>
        </div>

        <form method="post">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input name="nome" type="text" class="form-control" id="nome">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input name="email" type="email" class="form-control" id="email">
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input name="senha" type="password" class="form-control" id="senha">
            </div>
            <div class="mb-3">
                <label for="gpusuario" class="form-label">Grupo de Usuário</label>
                <select class="form-select" name="gpusuario" id="gpusuario">
                    <option value="">-- Selecione --</option>
                    <?php
                    $sql = "SELECT * FROM grupousuario ORDER BY id";
                    $resultado = mysqli_query($conexao, $sql);

                    while ($linha = mysqli_fetch_assoc($resultado)) {
                        echo "<option value='" . $linha['id'] . "'>" . $linha['descricao'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <button name="cadastrar" type="submit" class="btn btn-primary">Cadastrar</button>
            <a type="button" class="btn btn-secondary" href="usuario-listar.php">Voltar</a>
        </form>

    </div>


</body>

</html>