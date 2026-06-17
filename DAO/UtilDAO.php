<?php

// Garante que a sessão seja iniciada para ler o usuário logado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class UtilDAO {

    // Retorna o ID real do usuário que está logado no sistema
    public static function UsuarioLogado() {
        if (isset($_SESSION['id_usuario'])) {
            return $_SESSION['id_usuario'];
        }
        // Se não tiver sessão, você pode redirecionar para o login aqui futuramente
        return null; 
    }

    // MÉTODO DE CONEXÃO COM O BANCO DE DADOS
    public static function retornarConexao() {
        try {
            $host = '127.0.0.1';
            $db   = 'db_financeiro';
            $user = 'root';
            $pass = 'Nil1632*'; 

            // Ajustado para utf8mb4 (melhor suporte no Ubuntu)
            $conexao = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );

            return $conexao;

        } catch (PDOException $e) {
            // Em produção, o ideal é gravar em log, mas para o seu teste, o echo ajuda
            echo 'Erro ao conectar ao banco: ' . $e->getMessage();
            die();
        }
    }
}
