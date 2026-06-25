<?php
require_once './modulo/fdconnection.php';
require_once './modulo/fdquery.php';

$query = new FDQuery();

$query->SQL = "UPDATE lanches SET preco = :novo_preco WHERE id = :id";

$query->ParamByName("novo_preco", 29.90);
$query->ParamByName("id", 1);

if ($query->ExecSQL()) {
    echo "Preço atualizado com sucesso!";
}