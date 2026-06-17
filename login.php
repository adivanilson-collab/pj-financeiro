<?php
// 1. Inicia a sessão no topo para garantir que o login funcione em qualquer navegador
if (!isset($_SESSION)) {
    session_start();
}

// 2. Habilita erros para sabermos se o banco de dados falhar na VM
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 3. Carrega o UtilDAO que contém a nossa conexão
require_once 'DAO/UtilDAO.php'; 

if (isset($_POST['btn_acessar'])) {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    try {
        $conn = UtilDAO::retornarConexao();
        
        // Busca o usuário no banco
        $sql = "SELECT id_usuario, nome_usuario FROM tb_usuario WHERE email_usuario = ? AND senha_usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email, $senha]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            // Salva os dados na sessão
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
            
            // REDIRECIONAMENTO CORRIGIDO: Nome exato do seu arquivo inicial
            header("Location: _Inicial.php"); 
            exit;
        } else {
            $erro = "E-mail ou senha incorretos!";
        }
    } catch (Exception $e) {
        $erro = "Erro de conexão: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<?php include_once "_head.php"; ?>
<body style="background-color: #E2E2E2;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12">
                <br /><br />
                <h2> Controle Financeiro : ACESSO</h2>
                <h5>(Faça seu login para entrar no sistema)</h5>
                <br />
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong>Digite seus dados de acesso</strong>
                    </div>
                    <div class="panel-body">
                        <?php if(isset($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>
                        
                        <form role="form" method="POST" action="login.php">
                            <br />
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Seu e-mail" required />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="password" name="senha" class="form-control" placeholder="Sua senha" required />
                            </div>

                            <!-- O name="btn_acessar" é o que aciona o código PHP acima -->
                            <button type="submit" name="btn_acessar" class="btn btn-primary btn-block">Acessar Sistema</button>
                            <hr />
                            Ainda não tem cadastro? <a href="cadastro.php">Clique aqui</a> 
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
