<?php
session_start();
require_once 'DAO/TransacaoFinanceiraDAO.php';
require_once 'DAO/GrupoFinanceiroDAO.php';
require_once 'DAO/MetaFinanceiraDAO.php';
require_once 'DAO/ContaBancariaDAO.php';
require_once 'DAO/UtilDAO.php';

$idUsuario = UtilDAO::UsuarioLogado();

// Buscamos os dados para os selects
$grupoDao = new GrupoFinanceiroDAO();
$metaDao  = new MetaFinanceiraDAO();
$contaDao = new ContaBancariaDAO();

$grupos = $grupoDao->CarregarGruposUsuario($idUsuario);
$metas  = $metaDao->CarregarMinhasMetas($idUsuario);
$contas = $contaDao->CarregarContasUsuario($idUsuario);

require_once '_head.php'; 
?>
<body>
<?php include_once '_topo.php'; include_once '_menu.php'; ?>
<div id="page-wrapper">
    <div id="page-inner">
        <h2>Nova Transação Financeira</h2>
        <hr>
        <form action="TransSalvar_transacao.php" method="POST">
            <div class="form-group">
                <label>Tipo *</label>
                <select name="tipo" class="form-control" required>
                    <option value="">Selecione...</option>
                    <option value="1">Entrada</option>
                    <option value="2">Saída</option>
                </select>
            </div>
            <div class="form-group">
                <label>Data *</label>
                <input type="date" name="data" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>Valor (R$) *</label>
                <input type="number" step="0.01" name="valor" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Observação</label>
                <textarea name="obs" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Grupo (opcional)</label>
                <select name="idGrupo" class="form-control">
                    <option value="">-- Nenhum --</option>
                    <?php if($grupos) foreach ($grupos as $g): ?>
                        <option value="<?= $g['id_grupo'] ?>"><?= $g['nome_grupo'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Meta (opcional)</label>
                <select name="idMeta" class="form-control">
                    <option value="">-- Nenhuma --</option>
                    <?php if($metas) foreach ($metas as $m): ?>
                        <option value="<?= $m['id_meta'] ?>"><?= $m['nome_meta'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Conta *</label>
                <select name="idConta" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php if($contas) foreach ($contas as $c): ?>
                        <option value="<?= $c['id_conta'] ?>"><?= $c['nome_banco'] ?> - <?= $c['num_conta'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-success" type="submit">Salvar</button>
        </form>
    </div>
</div>
<?php require_once '_footer.php'; ?>
