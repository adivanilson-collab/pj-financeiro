<?php
    // Configurações do banco
    define('HOST', '127.0.0.1'); 
    define('USER', 'root'); 
    define('PASS', 'Nil1632*'); 
    define('DB', 'db_financeiro'); 

    class Conexao {

        /** @var PDO */
        private static $Connect;

        private static function Conectar() {
            try {
                if (self::$Connect == null):
                    $dsn = 'mysql:host=' . HOST . ';dbname=' . DB;
                    
                    // Adicionamos o array de opções para forçar o UTF-8 na conexão
                    $options = [
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ];

                    self::$Connect = new PDO($dsn, USER, PASS, $options);
                endif;
            } catch (PDOException $e) {
                echo "Erro na conexão: " . $e->getMessage();
                die();
            }
        
            return self::$Connect;
        }

        public static function retornarConexao() {
            return self::Conectar();
        }
    }
?>
