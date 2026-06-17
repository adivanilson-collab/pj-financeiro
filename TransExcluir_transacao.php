<?php
session_start();
require_once 'DAO/TransacaoFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php';

// 1. Verificamos se o ID da transação chegou pela URL
if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    
    $id = $_GET['cod'];
    $dao = new TransacaoFinanceiraDAO();

    // 2. Chamamos a função de exclusão do seu DAO
    $ret = $dao->ExcluirTransacaoFinanceira($id);

    // 3. Redirecionamos de volta para a consulta com o resultado
    header("location: TransConsultar_transacao.php?ret=$ret");
    exit;

} else {
    // Caso não tenha ID, apenas volta para a consulta
    header("location: TransConsultar_transacao.php");
    exit;
}
