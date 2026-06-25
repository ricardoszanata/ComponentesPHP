<?php
// Inclui as classes criadas
// mesma coisa que o alt+F11 do Delphi
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';
require_once './modulo/datasource.php';

echo "<h2>Listagem de Lanches - Padrão Delphi no PHP</h2>";

// 1. Instancia o FDQuery (ele já conecta sozinho no construtor)
$queryLanches = new FDQuery();

// 2. Define a propriedade SQL
$queryLanches->SQL = "SELECT id, nome, preco, categoria FROM lanches";

// 3. Dá o Open (Aloca na memória/Field Editor)
$queryLanches->Open();

// 4. Cria o DataSource apontando para o seu "DataSet" (a query)
$dsLanches = new DataSource($queryLanches);

// 5. Exibe visualmente como uma Grid na página!
$dsLanches->renderAsGrid();

// 6. Exibe visualmente como uma ListView na página!
$dsLanches->renderAsListView('nome');