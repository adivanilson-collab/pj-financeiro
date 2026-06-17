<?php
require_once 'DAO/GrupoFinanceiroDAO.php';
$dao = new GrupoFinanceiroDAO();

// Pega o ID da URL e garante que não está vazio
if (isset($_GET['cod'])) {
    $id = $_GET['cod'];
    $ret = $dao->ExcluirGrupoFinanceiro($id); // Use a variável $id que você criou acima
    
    header('location: GConsultar_grupoFinanceiro.php?ret=' . $ret);
    exit;
}
