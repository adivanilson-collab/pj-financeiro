<?php 
session_start();
require_once 'DAO/MetaFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php'; 

$dao = new MetaFinanceiraDAO();

// LÓGICA DE GRAVAÇÃO: Se o formulário for postado, ele cai aqui primeiro
if (isset($_POST['btn_salvar'])) {
    $nome = $_POST['nome_meta'];
    $valor_m = $_POST['valor_meta'];
    $valor_a = $_POST['valor_atual'];
    $data = $_POST['data_limite'];
    $desc = $_POST['descricao_meta'];
    $idUser = UtilDAO::UsuarioLogado();

    $ret = $dao->CadastrarMetaFinanceira($nome, $valor_m, $valor_a, $data, $desc, $idUser);

    if ($ret == 1) {
        header('location: MConsultar_meta.php?ret=1');
        exit;
    } else {
        $erro = "Erro ao gravar: " . $ret;
    }
}

require_once '_head.php'; 
?>
<body>
    <?php include_once '_topo.php'; include_once '_menu.php'; ?>
    <div id="page-wrapper">
        <div id="page-inner">
            <h2>Nova Meta Financeira</h2>
            <hr>
            <?php if(isset($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>

            <form action="MNova_meta.php" method="post">
                <div class="form-group">
                    <label>Nome da Meta:</label>
                    <input type="text" name="nome_meta" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Valor da Meta:</label>
                    <input type="number" step="0.01" name="valor_meta" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Valor Atual:</label>
                    <input type="number" step="0.01" name="valor_atual" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label>Data Limite:</label>
                    <input type="date" name="data_limite" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Descrição:</label>
                    <textarea name="descricao_meta" class="form-control" required></textarea>
                </div>
                <button type="submit" name="btn_salvar" class="btn btn-success">Salvar Meta</button>
            </form>
        </div>
    </div>
    <?php require_once '_footer.php'; ?>
