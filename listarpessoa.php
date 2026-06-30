<?php
// Inclui as classes criadas
// mesma coisa que o alt+F11 do Delphi
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';
require_once './modulo/datasource.php';

echo "<h2>Listagem de Pessoas - Padrão Delphi no PHP</h2>";

// 1. Instancia o FDQuery (ele já conecta sozinho no construtor)
$queryPessoas = new FDQuery();

// 2. Define a propriedade SQL
$queryPessoas->SQL = "SELECT id, nome, telefone, email FROM pessoas";

// 3. Dá o Open (Aloca na memória/Field Editor)
$queryPessoas->Open();

// 4. Cria o DataSource apontando para o seu "DataSet" (a query)
$dsPessoas = new DataSource($queryPessoas);

// 5. Exibe visualmente como uma Grid na página!
$dsPessoas->renderAsGrid();

// 6. Exibe visualmente como uma ListView na página!
$dsPessoas->renderAsListView('email');