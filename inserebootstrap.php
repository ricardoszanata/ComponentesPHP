<?php
// mesma coisa que o alt+F11 do Delphi
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = filter_input(INPUT_POST, 'nome');
    $p = filter_input(INPUT_POST, 'preco');
    $c = filter_input(INPUT_POST, 'categoria');

    $query = new FDQuery();

    // 1. Escreve o SQL usando os parâmetros com ":" (igual no Delphi)
    $query->SQL = "INSERT INTO lanches (nome, preco, categoria) VALUES (:nome, :preco, :categoria)";

    // 2. Passa os parâmetros usando o ParamByName
    $query->ParamByName("nome", $n);
    $query->ParamByName("preco", $p);
    $query->ParamByName("categoria", $c);

    // 3. Executa a gravação
    if ($query->ExecSQL()) {
        echo '<div class="alert alert-success" role="alert">Lanche inserido com sucesso!</div>';
    } else {
        echo '<div class="alert alert-danger" role="alert">Erro ao inserir o Lanche!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Cadastro de Lanches</title>
</head>

<body>
    <div class="container mt-5">
        <form action="" method="post">
            <div class="input-group mb-3">
                <span class="input-group-text" id="inputGroup-sizing-default">Produto</span>
                <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" name="nome" id="nome">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text" id="inputGroup-sizing-default">Preço</span>
                <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" name="preco" id="preco">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text" id="inputGroup-sizing-default">Categoria</span>
                <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" name="categoria" id="categoria">
            </div>
            <button type="submit" class="btn btn-primary" name="btngravar" id="btngravar">Gravar</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>