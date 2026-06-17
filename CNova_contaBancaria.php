<?php
require_once 'DAO/ContaBancariaDAO.php';
require_once 'DAO/UtilDAO.php';

// Verifica se os dados foram enviados via POST
if ($_POST) {
    $nomeBanco   = trim($_POST['nomeBanco']);
    $numAgencia  = trim($_POST['numAgencia']);
    $numConta    = trim($_POST['numConta']);
    $saldoConta  = trim($_POST['saldoConta']);
    
    $dao = new ContaBancariaDAO();
    
    // Chama a função de cadastrar passando o ID do usuário logado
    $ret = $dao->CadastrarConta($nomeBanco, $numAgencia, $numConta, $saldoConta, UtilDAO::UsuarioLogado());

    if ($ret == 1) {
        echo "<script>alert('Conta gravada com sucesso!'); window.location.href='CConsultar_contaBancaria.php';</script>";
    } else {
        echo "<script>alert('Ocorreu um erro ao gravar a conta.');</script>";
    }
}
?>

<?php require_once '_head.php'; ?>
<body>

<?php include_once '_topo.php'; ?>
<?php include_once '_menu.php'; ?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Cadastrar Nova Conta Bancária</h2>
        <hr>

        <form action="CNova_contaBancaria.php" method="post">

            <div class="form-group">
                <label>Nome do Banco:</label>
                <input type="text" name="nomeBanco" class="form-control" placeholder="Ex: Bradesco" required>
            </div>

            <div class="form-group">
                <label>Número da Agência:</label>
                <input type="text" name="numAgencia" class="form-control" placeholder="Ex: 1234" required>
            </div>

            <div class="form-group">
                <label>Número da Conta:</label>
                <input type="text" name="numConta" class="form-control" placeholder="Ex: 12345-6" required>
            </div>

            <div class="form-group">
                <label>Saldo Inicial:</label>
                <input type="number" step="0.01" name="saldoConta" class="form-control" placeholder="Ex: 1500.00" required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Salvar</button>
            <a href="CConsultar_contaBancaria.php" class="btn btn-default mt-3">Voltar</a>

        </form>
    </div>
</div>

</body>
</html>
