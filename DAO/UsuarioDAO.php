<?php

require_once 'UtilDAO.php';
require_once 'Conexao.php';

class UsuarioDAO extends Conexao {

    public function ValidarLogin($email, $senha) {
        if (empty($email) || empty($senha)) {
            return 0;
        } else if (strlen($senha) < 6 || strlen($senha) > 8) {
            return -2;
        } else {
            return 1;
        }
    }

    public function CadastrarUsuario($nome, $email, $senha, $repSenha, $datacadastro) {
        if (empty($nome) || empty($email) || empty($senha) || empty($repSenha) || empty($datacadastro)) {
            return 0;
        } else if (strlen($senha) < 6 || strlen($senha) > 8) {
            return -2;
        } else if ($senha != $repSenha) {
            return -3;
        } else {
            $conexao = parent::retornarConexao();
            // CORREÇÃO: Era 'inset', mudei para 'INSERT'
            $comando_sql = 'INSERT INTO tb_usuario(nome_usuario, email_usuario, senha_usuario, data_cadastro) VALUES (? , ? , ? , ?)';
            
            $sql = $conexao->prepare($comando_sql);
            $sql->bindValue(1, $nome);
            $sql->bindValue(2, $email);
            $sql->bindValue(3, $senha);
            $sql->bindValue(4, $datacadastro);

            try {
                $sql->execute();
                return 1;
            } catch (Exception $ex) {
                error_log($ex->getMessage());
                return -1;
            }
        }
    }

    public function CarregarMeusDados() {
        $conexao = parent::retornarConexao();
        // CORREÇÃO: Adicionada vírgula após email_usuario
        $comando_sql = 'SELECT nome_usuario, email_usuario, senha_usuario 
                        FROM tb_usuario 
                        WHERE id_usuario = ?';

        $sql = $conexao->prepare($comando_sql);
        $sql->bindValue(1, UtilDAO::UsuarioLogado());
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC); // Usando fetch para pegar apenas um usuário
    }

    public function GravarMeusDados($nome, $email, $senha, $repSenha) {
        if (empty($nome) || empty($email) || empty($senha) || empty($repSenha)) {
            return 0;
        } elseif (strlen($senha) < 6 || strlen($senha) > 8) {
            return -2;
        } else if ($senha != $repSenha) {
            return -3;
        } else {
            $conexao = parent::retornarConexao();
            // CORREÇÃO: Adicionadas vírgulas entre os campos do SET
            $comando_sql = 'UPDATE tb_usuario 
                            SET nome_usuario = ?, email_usuario = ?, senha_usuario = ? 
                            WHERE id_usuario = ?';

            $sql = $conexao->prepare($comando_sql);
            $sql->bindValue(1, $nome);
            $sql->bindValue(2, $email);
            $sql->bindValue(3, $senha);
            $sql->bindValue(4, UtilDAO::UsuarioLogado());

            try {
                $sql->execute();
                return 1;
            } catch (Exception $ex) {
                error_log($ex->getMessage());
                return -1;
            }
        }
    }
}
