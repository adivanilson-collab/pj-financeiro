<?php

require_once 'UtilDAO.php';

class TransacaoFinanceiraDAO extends UtilDAO
{
    public function CadastrarTransacaoFinanceira($tipo, $data, $valor, $obs, $idGrupo, $idMeta, $idConta, $idUsuario)
    {
        if (empty($tipo) || empty($data) || empty($valor) || empty($idConta) || empty($idUsuario)) {
            return 0;
        }

        $con = parent::retornarConexao();

        $sql = $con->prepare("INSERT INTO tb_transacao_financeira
                              (tipo_transacao, data_transacao, valor_transacao, obs_transacao,
                               id_grupo, id_meta, id_conta, id_usuario)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $sql->bindValue(1, $tipo);
        $sql->bindValue(2, $data);
        $sql->bindValue(3, $valor);
        $sql->bindValue(4, $obs);
        $sql->bindValue(5, !empty($idGrupo) ? $idGrupo : null);
        $sql->bindValue(6, !empty($idMeta) ? $idMeta : null);
        $sql->bindValue(7, $idConta);
        $sql->bindValue(8, $idUsuario);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            error_log("Erro SQL Transação: " . $e->getMessage());
            return -1;
        }
    }

    public function CarregarTransacoesUsuario($idUsuario)
    {
        if (empty($idUsuario)) {
            return [];
        }

        $con = parent::retornarConexao();

        // NOMES DAS TABELAS CORRIGIDOS: tb_conta_bancaria e tb_meta_financeira
        $sql = $con->prepare("SELECT t.id_transacao, 
                                     t.tipo_transacao, 
                                     t.data_transacao, 
                                     t.valor_transacao, 
                                     t.obs_transacao,
                                     g.nome_grupo, 
                                     c.nome_banco,
                                     m.nome_meta
                              FROM tb_transacao_financeira as t
                              LEFT JOIN tb_grupo_financeiro as g ON g.id_grupo = t.id_grupo
                              LEFT JOIN tb_meta_financeira as m ON m.id_meta = t.id_meta
                              INNER JOIN tb_conta_bancaria as c ON c.id_conta = t.id_conta
                              WHERE t.id_usuario = ?
                              ORDER BY t.data_transacao DESC");

        $sql->bindValue(1, $idUsuario);

        try {
            $sql->execute();
            return $sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao carregar transações: " . $e->getMessage());
            return [];
        }
    }

    public function ExcluirTransacaoFinanceira($idTransacao)
    {
        if (empty($idTransacao)) return 0;

        $con = parent::retornarConexao();
        $sql = $con->prepare("DELETE FROM tb_transacao_financeira WHERE id_transacao = ?");
        $sql->bindValue(1, $idTransacao);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $e) {
            return -1;
        }
    }
}
