<?php
// mesma coisa que o alt+F11 do Delphi
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = filter_input(INPUT_POST, 'edtid');
    $nome = filter_input(INPUT_POST, 'edtnome');
    $telefone = filter_input(INPUT_POST, 'edttelefone');
    $email = filter_input(INPUT_POST, 'edtemail');

    $query = new FDQuery();

    // 1. Escreve o SQL usando os parâmetros com ":" (igual no Delphi)
    $query->SQL = "UPDATE pessoas SET nome=:nome, telefone=:telefone, email=:email WHERE id=:id";

    // 2. Passa os parâmetros usando o ParamByName
    $query->ParamByName("id", $id);
    $query->ParamByName("nome", $nome);
    $query->ParamByName("telefone", $telefone);
    $query->ParamByName("email", $email);

    // 3. Executa a gravação
    if ($query->ExecSQL()) {
        echo '<div class="container-fluid mt-5"><div class="alert alert-success"><h3>Pessoa inserida com sucesso usando ExecSQL!</h3></div></div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Cadastra Pessoa</title>
</head>

<body>
    <div class="container mt-5">
        <form action="" method="post">
            <div class="input-group mb-3">
                <span class="input-group-text">Id:</span>
                <input type="text" name="edtid" id="edtid" class="form-control">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text">Nome:</span>
                <input type="text" name="edtnome" id="edtnome" class="form-control">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text">Telefone:</span>
                <input type="text" name="edttelefone" id="edttelefone" class="form-control">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text">E-mail:</span>
                <input type="email" name="edtemail" id="edtemail" class="form-control">
            </div>
            <button type="submit" class="btn btn-info" name="btngravar" id="btngravar">GRAVAR</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>