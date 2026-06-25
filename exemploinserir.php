<?php
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';

$query = new FDQuery();

// 1. Escreve o SQL usando os parâmetros com ":" (igual no Delphi)
$query->SQL = "INSERT INTO lanches (nome, preco, categoria) VALUES (:nome, :preco, :categoria)";

// 2. Passa os parâmetros usando o ParamByName
$query->ParamByName("nome", "X-Salada Especial");
$query->ParamByName("preco", 27.50);
$query->ParamByName("categoria", "Lanches");

// 3. Executa a gravação
if ($query->ExecSQL()) {
    echo "Lanche inserido com sucesso usando ExecSQL!";
}