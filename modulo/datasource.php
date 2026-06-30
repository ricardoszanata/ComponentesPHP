<?php

class DataSource
{
    private $fdQuery;

    // Vincula diretamente ao FDQuery (Propriedade DataSet do DataSource no Delphi)
    public function __construct(FDQuery $query)
    {
        $this->fdQuery = $query;
    }

    // Consome visualmente via Grid (Tabela HTML)
    public function renderAsGrid()
    {
        $dados = $this->fdQuery->fields;

        if (empty($dados)) {
            echo '<div class="container mt-3">';
            echo '<p>Nenhum registro encontrado no DataSource.</p>';
            return;
        }

        echo '<table class="table table-striped">';

        // 1. Monta o cabeçalho (Field Editor) dinamicamente usando as chaves do array
        echo '<thead>';
        echo '<tr>';
        foreach (array_keys($dados[0]) as $coluna) {
            echo "<th>" . strtoupper($coluna) . "</th>";
        }
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        // 2. Monta as linhas da tabela (os registros da memória)
        foreach ($dados as $linha) {
            echo "<tr>";
            foreach ($linha as $valor) {
                echo "<td>" . $valor . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
        echo '</div>';
    }

    // Consome visualmente via ListView (Lista HTML)
    public function renderAsListView($campoExibicao)
    {
        $dados = $this->fdQuery->fields;
        echo '<div class="container mt-3">';
        echo '<ul class="list-group list-group-flush">';
        foreach ($dados as $linha) {
            if (isset($linha[$campoExibicao])) {
                echo '<li class="list-group-item">' . $linha[$campoExibicao] . '</li>';
            }
        }
        echo '</ul>';
        echo '</div>';
    }
}
