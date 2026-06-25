<?php

class DataSource {
    private $fdQuery;

    // Vincula diretamente ao FDQuery (Propriedade DataSet do DataSource no Delphi)
    public function __construct(FDQuery $query) {
        $this->fdQuery = $query;
    }

    // Consome visualmente via Grid (Tabela HTML)
    public function renderAsGrid() {
        $dados = $this->fdQuery->fields;

        if (empty($dados)) {
            echo "<p>Nenhum registro encontrado no DataSource.</p>";
            return;
        }

        echo "<table border='1' style='border-collapse: collapse; width: 100%; text-align: left;'>";
        
        // 1. Monta o cabeçalho (Field Editor) dinamicamente usando as chaves do array
        echo "<tr style='background-color: #f2f2f2;'>";
        foreach (array_keys($dados[0]) as $coluna) {
            echo "<th>" . strtoupper($coluna) . "</th>";
        }
        echo "</tr>";

        // 2. Monta as linhas da tabela (os registros da memória)
        foreach ($dados as $linha) {
            echo "<tr>";
            foreach ($linha as $valor) {
                echo "<td>" . $valor . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    }
    
    // Consome visualmente via ListView (Lista HTML)
    public function renderAsListView($campoExibicao) {
        $dados = $this->fdQuery->fields;
        
        echo "<ul>";
        foreach ($dados as $linha) {
            if (isset($linha[$campoExibicao])) {
                echo "<li>" . $linha[$campoExibicao] . "</li>";
            }
        }
        echo "</ul>";
    }
}