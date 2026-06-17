<?php
require_once 'DAO/ContaBancariaDAO.php';
require_once 'DAO/UtilDAO.php';

UtilDAO::UsuarioLogado();

if (
    !isset($_POST['nomeBanco']) ||
    !isset($_POST['numAgencia']) ||
    !isset($_POST['numConta']) ||
    !isset($_POST['saldoConta']) ||
    !isset($_POST['idConta'])
) {
    header('location: CConsultar_contaBancaria.php?ret=0');
    exit;
}

$nomeBanco   = trim($_POST['nomeBanco']);
$numAgencia  = trim($_POST['numAgencia']);
$numConta    = trim($_POST['numConta']);
$saldoConta  = trim($_POST['saldoConta']);
$idConta     = $_POST['idConta'];

// ... seu código anterior ...

$dao = new ContaBancariaDAO();

$ret = $dao->AtualizarConta(
    $idConta,
    $nomeBanco,
    $numAgencia,
    $numConta,
    $saldoConta,
    UtilDAO::UsuarioLogado()
);

// ADICIONE ESTE BLOCO ABAIXO:
if ($ret == 1) {
    // Sucesso: volta para a consulta
    header('location: CConsultar_contaBancaria.php?ret=1');
} else {
    // Erro: volta para a edição com o ID da conta
    header("location: CEditarContaBancaria.php?id=$idConta&ret=0");
}
exit; // Interrompe a execução para garantir o redirecionamento
