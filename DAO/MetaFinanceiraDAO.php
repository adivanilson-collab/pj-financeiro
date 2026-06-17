<?php

require_once 'UtilDAO.php';

class MetaFinanceiraDAO extends UtilDAO
{
    public function CadastrarMetaFinanceira($nomeMeta, $valorMeta, $valorAtual, $dataLimite, $descricaoMeta, $idUsuario)
    {
        if (empty($nomeMeta) || empty($valorMeta) || empty($dataLimite) || empty($idUsuario)) {
            return 0;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("INSERT INTO tb_meta_financeira
                             (nome_meta, valor_meta, valor_atual, data_limite, descricao_meta, tb_usuario)
                             VALUES (?, ?, ?, ?, ?, ?)");

        $sql->bindValue(1, $nomeMeta);
        $sql->bindValue(2, $valorMeta);
        $sql->bindValue(3, $valorAtual);
        $sql->bindValue(4, $dataLimite);
        $sql->bindValue(5, $descricaoMeta);
        $sql->bindValue(6, $idUsuario);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            error_log($e->getMessage());
            return -1;
        }
    }

    public function CarregarMinhasMetas($idUsuario)
    {
        if (empty($idUsuario)) {
            return [];
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("SELECT id_meta, nome_meta, valor_meta, valor_atual, data_limite, descricao_meta
                              FROM tb_meta_financeira
                              WHERE tb_usuario = ?
                              ORDER BY id_meta DESC");

        $sql->bindValue(1, $idUsuario);

        try {
            $sql->execute();
            return $sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function CarregarMetaPorID($idMeta)
    {
        if (empty($idMeta)) {
            return null;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("SELECT id_meta, nome_meta, valor_meta, valor_atual, data_limite, descricao_meta
                              FROM tb_meta_financeira
                              WHERE id_meta = ?");

        $sql->bindValue(1, $idMeta);

        try {
            $sql->execute();
            return $sql->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    // ADICIONADA: Função que o seu MAtualizar_meta.php está pedindo
    public function AtualizarValorAtual($idMeta, $novoValor)
    {
        if (empty($idMeta) || !is_numeric($novoValor)) {
            return 0;
        }

        $con = parent::retornarConexao();
        $sql = $con->prepare("UPDATE tb_meta_financeira SET valor_atual = ? WHERE id_meta = ?");
        $sql->bindValue(1, $novoValor);
        $sql->bindValue(2, $idMeta);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            return -1;
        }
    }

    public function AtualizarMetaFinanceira($idMeta, $nomeMeta, $valorMeta, $valorAtual, $dataLimite, $descricaoMeta, $idUsuario)
    {
        if (empty($idMeta) || empty($nomeMeta) || empty($valorMeta) || empty($dataLimite) || empty($idUsuario)) {
            return 0;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("UPDATE tb_meta_financeira 
                              SET nome_meta = ?, 
                                  valor_meta = ?, 
                                  valor_atual = ?, 
                                  data_limite = ?, 
                                  descricao_meta = ? 
                              WHERE id_meta = ? AND tb_usuario = ?");

        $sql->bindValue(1, $nomeMeta);
        $sql->bindValue(2, $valorMeta);
        $sql->bindValue(3, $valorAtual);
        $sql->bindValue(4, $dataLimite);
        $sql->bindValue(5, $descricaoMeta);
        $sql->bindValue(6, $idMeta);
        $sql->bindValue(7, $idUsuario);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            error_log($e->getMessage());
            return -1;
        }
    }

    public function ExcluirMetaFinanceira($idMeta)
    {
        if (empty($idMeta)) {
            return 0;
        }

        $con = parent::retornarConexao();
        $sql = $con->prepare("DELETE FROM tb_meta_financeira WHERE id_meta = ?");
        $sql->bindValue(1, $idMeta);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            return -1;
        }
    }
}
