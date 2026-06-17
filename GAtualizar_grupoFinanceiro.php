<?php
session_start();
require_once 'DAO/GrupoFinanceiroDAO.php';

$dao = new GrupoFinanceiroDAO();

// 1. Pegamos o ID que vem da consulta (URL)
if (isset($_GET['cod'])) {
    $id = $_GET['cod'];
    $g = $dao->CarregarGrupoPorID($id);
}

// Se não achar o grupo ou o ID for inválido, volta
if (!$g) {
    header('location: GConsultar_grupoFinanceiro.php');
    exit;
}

require_once '_head.php';
?>
<body>
    <?php include_once '_topo.php'; include_once '_menu.php'; ?>

    <div id="page-wrapper">
        <div id="page-inner">
            <h2>Editar Grupo Financeiro</h2>
            <hr>

            <form action="GEditar_grupoFinanceiro.php" method="post">
                <!-- CAMPO CHAVE: O ID oculto para o banco saber quem atualizar -->
                <input type="hidden" name="id_grupo" value="<?= $g['id_grupo'] ?>">

                <div class="form-group">
                    <label>Nome do Grupo:</label>
                    <input type="text" name="nome_grupo" class="form-control" value="<?= $g['nome_grupo'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Data de Cadastro:</label>
                    <input type="date" name="data_cadastro" class="form-control" value="<?= $g['data_cadastro'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Descrição:</label>
                    <textarea name="descricao_grupo" class="form-control" required><?= $g['descricao_grupo'] ?></textarea>
                </div>

                <button type="submit" name="btn_atualizar" class="btn btn-success">Atualizar</button>
                <a href="GConsultar_grupoFinanceiro.php" class="btn btn-primary">Voltar</a>
            </form>
        </div>
    </div>
</body>
</html>
