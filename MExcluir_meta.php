<?php
// 1. Iniciamos a sessão para segurança (opcional, mas recomendado)
session_start();

require_once 'DAO/MetaFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php'; 

$dao = new MetaFinanceiraDAO();

// 2. Pegamos o ID que veio da URL (cod)
if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    
    $id = $_GET['cod']; // Esta é a variável que recebeu o valor
    
    // 3. Chamamos a função usando a variável correta ($id)
    $ret = $dao->ExcluirMetaFinanceira($id);

    // 4. Redireciona de volta para a consulta com o resultado (ret)
    header("location: MConsultar_meta.php?ret=$ret");
    exit;

} else {
    // Se não vier ID, apenas volta para a consulta
    header("location: MConsultar_meta.php");
    exit;
}
