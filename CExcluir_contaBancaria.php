<?php
require_once 'DAO/ContaBancariaDAO.php';
require_once 'DAO/UtilDAO.php';

// Verifica se o ID foi passado na URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $idConta = $_GET['id'];
    $dao = new ContaBancariaDAO();

    try {
        // Tentativa de exclusão
        $ret = $dao->ExcluirConta($idConta);

        if ($ret == 1) {
            // Se funcionou, volta para a lista com sucesso
            header('location: CConsultar_contaBancaria.php?ret=1');
            exit;
        } else {
            // Se o DAO retornar -1 ou 0 sem lançar exceção
            header('location: CConsultar_contaBancaria.php?ret=-1');
            exit;
        }

    } catch (PDOException $e) {
        // MODO DIAGNÓSTICO: Se o banco recusar (por causa de transações), o erro aparecerá aqui
        echo "<div style='font-family:sans-serif; padding:20px; border:1px solid red; background:#fff5f5;'>";
        echo "<h3>Não foi possível excluir esta conta!</h3>";
        echo "<p><strong>Motivo técnico:</strong> " . $e->getMessage() . "</p>";
        echo "<hr>";
        echo "<p>Provavelmente existem <b>Transações Financeiras</b> vinculadas a esta conta.</p>";
        echo "<a href='CConsultar_contaBancaria.php'>Voltar para a lista</a>";
        echo "</div>";
        exit;
    }

} else {
    // Se não houver ID válido na URL
    header('location: CConsultar_contaBancaria.php');
    exit;
}
