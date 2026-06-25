<?php

class FDQuery {
    private $conexao;
    private $statement;
    public $SQL;
    public $fields = []; // Memória para o SELECT
    private $parametros = []; // Memória para o ParamByName

    public function __construct() {
        $this->conexao = FDConnection::conectar();
    }

    // Simula o query.ParamByName('nome').AsString := ...
    public function ParamByName($parametro, $valor) {
        // Guardamos o parâmetro associando ao seu valor
        $this->parametros[$parametro] = $valor;
    }

    // Limpa os parâmetros e a query (boa prática do Delphi)
    public function Close() {
        $this->fields = [];
        $this->parametros = [];
        $this->SQL = "";
    }

    public function Open() {
        if (empty($this->SQL)) {
            throw new Exception("A propriedade SQL está vazia.");
        }

        try {
            $this->statement = $this->conexao->prepare($this->SQL);
            
            // Vincula os parâmetros dinamicamente se eles existirem
            foreach ($this->parametros as $param => $value) {
                $this->statement->bindValue(":" . $param, $value);
            }

            $this->statement->execute();
            $this->fields = $this->statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erro no Open: " . $e->getMessage());
        }
    }

    // O ExecSQL executa comandos que alteram o banco e não retornam linhas
    public function ExecSQL() {
        if (empty($this->SQL)) {
            throw new Exception("A propriedade SQL está vazia.");
        }

        try {
            $this->statement = $this->conexao->prepare($this->SQL);
            
            // Vincula os parâmetros enviados via ParamByName
            foreach ($this->parametros as $param => $value) {
                $this->statement->bindValue(":" . $param, $value);
            }

            $sucesso = $this->statement->execute();
            
            // Após executar, limpa os parâmetros para a próxima operação
            $this->parametros = []; 
            
            return $sucesso;
        } catch (Exception $e) {
            die("Erro no ExecSQL: " . $e->getMessage());
        }
    }
}