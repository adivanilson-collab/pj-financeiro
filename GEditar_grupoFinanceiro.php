<?php
session_start();
require_once 'DAO/GrupoFinanceiroDAO.php';

if (isset($_POST['id_grupo'])) {
    $id      = $_POST['id_grupo'];
    $nome    = $_POST['nome_grupo'];
    $data    = $_POST['data_cadastro'];
    $desc    = $_POST['descricao_grupo'];
    $idUser  = $_SESSION['id_usuario']; 

    $dao = new GrupoFinanceiroDAO();
    $ret = $dao->AtualizarGrupoFinanceiro($id, $nome, $data, $desc, $idUser);

    if ($ret == 1) {
        header('location: GConsultar_grupoFinanceiro.php?ret=1');
    } else {
        echo "Erro ao atualizar. Código: " . $ret;
    }
    exit;
} else {
    header('location: GConsultar_grupoFinanceiro.php');
    exit;
}
