<?php 
require_once 'DAO/GrupoFinanceiroDAO.php';
require_once 'DAO/UtilDAO.php'; 

if (isset($_POST['btn_salvar'])) {
    $nome = $_POST['nome_grupo'];
    $data = $_POST['data_cadastro'];
    $desc = $_POST['descricao_grupo'];

    $dao = new GrupoFinanceiroDAO();
    
    // Agora usando o nome correto da função e passando os 4 parâmetros necessários
    $ret = $dao->CadastrarGrupoFinanceiro($nome, $data, $desc, UtilDAO::UsuarioLogado());

    if ($ret == 1) {
        echo "<script>alert('Gravado com sucesso!');</script>";
    } else if ($ret == 0) {
        echo "<script>alert('Preencha todos os campos!');</script>";
    } else {
        echo "<script>alert('Ocorreu um erro ao gravar.');</script>";
    }
}

require_once '_head.php'; 
?>
<body>

<?php include_once '_topo.php'; ?>
   
<?php include_once '_menu.php'; ?>

    <div id="page-wrapper">
        <div id="page-inner">

            <h2>Novo Grupo Financeiro</h2>
            <hr>

            <!-- Adicionado method e action -->
            <form action="GNovo_grupoFinanceiro.php" method="post">
                <div class="form-group">
                    <label>Nome do Grupo:</label>
                    <input type="text" name="nome_grupo" maxlength="60" class="form-control" placeholder="Digite o nome do grupo..." required>
                </div>

                <div class="form-group">
                    <label>Data de Cadastro:</label>
                    <input type="date" name="data_cadastro" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label>Descrição:</label>
                    <textarea name="descricao_grupo" maxlength="200" class="form-control" placeholder="Digite a descrição (opcional)"></textarea>
                </div>

                <!-- Adicionado o type="submit" e o name="btn_salvar" -->
                <button type="submit" name="btn_salvar" class="btn btn-success">Salvar</button>
            </form>

        </div>
    </div>

    <?php // include __DIR__ . '/footer.php'; ?> <!-- Removi o __DIR__ pois pode conflitar se o arquivo não existir na raiz -->
</body>
</html>
