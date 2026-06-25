<?php
class FDConnection
{
    private static $dbname = "lanchonete2";
    private static $host = "127.0.0.1";
    private static $user = "root";
    private static $pass = "";
    private static $con = null;

    // Construtor privado/bloqueado para ninguém dar "new Conexao()" igual no Delphi
    public function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function conectar()
    {
        if (null === self::$con) {
            try {
                // Ativa a conexão com o banco (Igual ao Connected = True do FDConnection)
                self::$con = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$dbname, 
                    self::$user, 
                    self::$pass, 
                    array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
                );
                
                // Trouxe para cá a configuração extra para o PDO lançar exceções em caso de erros de SQL
                self::$con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            } catch (Exception $erro) {
                die("Erro de Conexão: " . $erro->getMessage());
            }
        }
        return self::$con;
    }

    public static function desconectar()
    {
        self::$con = null;
    }
}