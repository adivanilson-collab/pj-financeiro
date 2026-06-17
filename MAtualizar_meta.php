<?php
session_start();
require_once 'DAO/MetaFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php';

$dao = new MetaFinanceiraDAO();

// 1. Pega o ID que veio da consulta
$idMeta = isset($_GET['cod']) ? $_GET['cod'] : null;

// 2. Busca os dados para preencher o formulário
$m = $dao->CarregarMetaPorID($idMeta);

if (!$m) {
    header('location: MConsultar_meta.php');
    exit;
}
?>

<?php require_once '_head.php'; ?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Editar Meta Financeira</h2>
        <hr>
        <form action="MEditar_meta.php" method="post">
            <input type="hidden" name="id_meta" value="<?= $m['id_meta'] ?>">
            
            <div class="form-group">
                <label>Nome:</label>
                <input type="text" name="nome_meta" class="form-control" value="<?= $m['nome_meta'] ?>" required>
            </div>

            <div class="form-group">
                <label>Valor Meta:</label>
                <input type="number" step="0.01" name="valor_meta" class="form-control" value="<?= $m['valor_meta'] ?>" required>
            </div>

            <div class="form-group">
                <label>Valor Atual:</label>
                <input type="number" step="0.01" name="valor_atual" class="form-control" value="<?= $m['valor_atual'] ?>" required>
            </div>

            <div class="form-group">
                <label>Data Limite:</label>
                <input type="date" name="data_limite" class="form-control" value="<?= $m['data_limite'] ?>" required>
            </div>

            <div class="form-group">
                <label>Descrição:</label>
                <textarea name="descricao_meta" class="form-control" required><?= $m['descricao_meta'] ?? '' ?></textarea>
            </div>

            <button class="btn btn-success">Atualizar</button>
            <a href="MConsultar_meta.php" class="btn btn-primary">Voltar</a>
        </form>
    </div>
</div>

<?php require_once '_footer.php'; ?>
