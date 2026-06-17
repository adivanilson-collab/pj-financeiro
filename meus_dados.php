<?php
session_start();
require_once 'DAO/UsuarioDAO.php';
require_once 'DAO/UtilDAO.php';

$dao = new UsuarioDAO();

// 1. Lógica para Gravar as alterações
if (isset($_POST['btn_gravar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $repSenha = $_POST['rep_senha'];

    // Chama a função de gravar do seu DAO
    $ret = $dao->GravarMeusDados($nome, $email, $senha, $repSenha);
}

// 2. CORREÇÃO: Chama o nome EXATO da função que está no seu DAO (CarregarMeusDados)
$dados = $dao->CarregarMeusDados();

require_once '_head.php';
?>
<body>
    <div id="wrapper">
        <?php include_once '_topo.php'; include_once '_menu.php'; ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <h2>Meus Dados</h2>
                <h5>Altere seus dados de cadastro abaixo:</h5>
                <hr />

                <?php 
                if (isset($ret)) {
                    if ($ret == 1) echo "<div class='alert alert-success'>Dados atualizados com sucesso!</div>";
                    else if ($ret == 0) echo "<div class='alert alert-warning'>Preencha todos os campos!</div>";
                    else if ($ret == -2) echo "<div class='alert alert-warning'>A senha deve ter entre 6 e 8 caracteres!</div>";
                    else if ($ret == -3) echo "<div class='alert alert-warning'>As senhas não conferem!</div>";
                    else echo "<div class='alert alert-danger'>Erro ao gravar os dados.</div>";
                }
                ?>

                <form action="meus_dados.php" method="post">
                    <div class="form-group">
                        <label>Nome</label>
                        <input name="nome" class="form-control" value="<?= $dados['nome_usuario'] ?>" required />
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" class="form-control" value="<?= $dados['email_usuario'] ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Nova Senha (6 a 8 caracteres)</label>
                        <input type="password" name="senha" class="form-control" value="<?= $dados['senha_usuario'] ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Repetir Senha</label>
                        <input type="password" name="rep_senha" class="form-control" value="<?= $dados['senha_usuario'] ?>" required />
                    </div>
                    <button type="submit" name="btn_gravar" class="btn btn-success">Gravar Alterações</button>
                </form>
            </div>
        </div>
    </div>
    <?php include_once '_footer.php'; ?>
</body>
</html>
