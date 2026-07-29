<?php
// Inclui as classes criadas
// mesma coisa que o alt+F11 do Delphi
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';
require_once './modulo/datasource.php';

// 1. Instancia o FDQuery (ele já conecta sozinho no construtor)
$queryLanches = new FDQuery();

// 2. Define a propriedade SQL
$queryLanches->SQL = "SELECT id, nome, preco, categoria FROM lanches";

// 3. Dá o Open (Aloca na memória/Field Editor)
$queryLanches->Open();

// 4. Cria o DataSource apontando para o seu "DataSet" (a query)
$dsLanches = new DataSource($queryLanches);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Lista</title>
</head>

<body>
    <div class="container mt-3">
        <?php
        echo "<h2>Listagem de Lanches - Padrão Delphi no PHP</h2>";
        // 5. Exibe visualmente como uma Grid na página!
        $dsLanches->renderAsGrid();

        // 6. Exibe visualmente como uma ListView na página!
        $dsLanches->renderAsListView('nome');

        //7. Exibe visualmente um conjunto de Cards na página!
        $dsLanches->renderAsCard();
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>