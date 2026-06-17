<?php
session_start();
require_once 'DAO/TransacaoFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php';

if (isset($_POST['tipo'])) {
    $idUser = UtilDAO::UsuarioLogado();
    $dao = new TransacaoFinanceiraDAO();

    $tipo = $_POST['tipo'];
    $data = $_POST['data'];
    $valor = $_POST['valor'];
    $obs = $_POST['obs'];
    $idGrupo = !empty($_POST['idGrupo']) ? $_POST['idGrupo'] : null;
    $idMeta = !empty($_POST['idMeta']) ? $_POST['idMeta'] : null;
    $idConta = $_POST['idConta'];

    // Chamando o cadastro no banco
    $ret = $dao->CadastrarTransacaoFinanceira($tipo, $data, $valor, $obs, $idGrupo, $idMeta, $idConta, $idUser);

    header("location: TransConsultar_transacao.php?ret=$ret");
    exit;
}
