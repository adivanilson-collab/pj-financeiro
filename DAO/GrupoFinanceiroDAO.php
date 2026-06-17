<?php

require_once 'UtilDAO.php';

class GrupoFinanceiroDAO extends UtilDAO
{
   
    public function CadastrarGrupoFinanceiro($nomeGrupo, $dataCadastro, $descricaoGrupo, $idUsuario)
    {
        if (empty(trim($nomeGrupo)) || empty(trim($dataCadastro)) || 
            empty(trim($descricaoGrupo)) || empty($idUsuario)) {
            return 0; // erro: campos vazios
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("
            INSERT INTO tb_grupo_financeiro
            (nome_grupo, data_cadastro, descricao_grupo, tb_usuario)
            VALUES
            (?, ?, ?, ?)
        ");

        $sql->bindValue(1, $nomeGrupo);
        $sql->bindValue(2, $dataCadastro);
        $sql->bindValue(3, $descricaoGrupo);
        $sql->bindValue(4, $idUsuario);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            return -1; 
        }
    }

    public function CarregarGruposUsuario($idUsuario)
    {
        if (empty($idUsuario)) {
            return 0;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("
            SELECT id_grupo, nome_grupo, data_cadastro, descricao_grupo
            FROM tb_grupo_financeiro
            WHERE tb_usuario = ?
            ORDER BY nome_grupo ASC
        ");

        $sql->bindValue(1, $idUsuario);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function CarregarGrupoPorID($idGrupo)
    {
        if (empty($idGrupo)) {
            return null;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("
            SELECT id_grupo, nome_grupo, data_cadastro, descricao_grupo
            FROM tb_grupo_financeiro
            WHERE id_grupo = ?
        ");

        $sql->bindValue(1, $idGrupo);
        $sql->execute();

        // Retorna apenas uma linha (o grupo específico)
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function AtualizarGrupoFinanceiro($idGrupo, $nomeGrupo, $dataCadastro, $descricaoGrupo, $idUsuario)
    {
        if (empty($idGrupo) || empty(trim($nomeGrupo)) || empty(trim($dataCadastro)) ||
            empty(trim($descricaoGrupo)) || empty($idUsuario)) {
            return 0; 
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("
            UPDATE tb_grupo_financeiro
            SET nome_grupo = ?, 
                data_cadastro = ?, 
                descricao_grupo = ?
            WHERE id_grupo = ? AND tb_usuario = ?
        ");

        $sql->bindValue(1, $nomeGrupo);
        $sql->bindValue(2, $dataCadastro);
        $sql->bindValue(3, $descricaoGrupo);
        $sql->bindValue(4, $idGrupo);
        $sql->bindValue(5, $idUsuario);

        try {
            $sql->execute();
            // Verifica se alguma linha foi realmente alterada
            return 1;
        } catch (Exception $e) {
            return -1;
        }
    }

    public function ExcluirGrupoFinanceiro($idGrupo)
    {
        if (empty($idGrupo)) {
            return 0;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("
            DELETE FROM tb_grupo_financeiro
            WHERE id_grupo = ?
        ");

        $sql->bindValue(1, $idGrupo);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            return -1;
        }
    }
}
