<?php
session_start();
require_once 'DAO/MetaFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php';

// Verifica se o formulário foi enviado
if (isset($_POST['id_meta'])) {
    
    $id_meta = $_POST['id_meta'];
    $nome    = $_POST['nome_meta'];
    $valor_m = $_POST['valor_meta'];
    $valor_a = $_POST['valor_atual'];
    $data    = $_POST['data_limite'];
    $desc    = $_POST['descricao_meta'];
    
    // Pega o ID do usuário logado para segurança
    $id_user = UtilDAO::UsuarioLogado(); 

    $dao = new MetaFinanceiraDAO();
    
    // Chama a função de atualizar que incluímos no seu DAO
    $ret = $dao->AtualizarMetaFinanceira($id_meta, $nome, $valor_m, $valor_a, $data, $desc, $id_user);

    if ($ret == 1) {
        // Sucesso: volta para a consulta com aviso de sucesso
        header('location: MConsultar_meta.php?ret=1');
        exit;
    } else {
        // Erro: Mostra o código do erro para debug
        echo "Erro ao atualizar no banco de dados. Código: " . $ret;
    }

} else {
    // Se tentarem acessar o arquivo sem postar o formulário
    header('location: MConsultar_meta.php');
    exit;
}
