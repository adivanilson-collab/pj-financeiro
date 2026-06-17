<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php
require_once 'DAO/Conexao.php'; // Carrega a classe de conexão

if (isset($_POST['btn_finalizar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if (empty($nome) || empty($email) || empty($senha)) {
        echo "<script>alert('Preencha todos os campos!');</script>";
    } else {
        try {
            $conn = Conexao::retornarConexao();
            // O nome das colunas abaixo deve ser o mesmo que você criou no banco
            $sql = "INSERT INTO tb_usuario (nome_usuario, email_usuario, senha_usuario, data_cadastro) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            
            $data_atual = date('Y-m-d');
            $stmt->execute([$nome, $email, $senha, $data_atual]);

            echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='login.php';</script>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Erro ao salvar no banco: " . $e->getMessage() . "</div>";
        }
    }
}

include_once "_head.php";
?>
<body>
    <div class="container">
        <div class="row text-center  ">
            <div class="col-md-12">
                <br >
                <br >
                <h2>Controle Financeiro : Cadastro </h2>
               
                <h5>(Registre seu cadastro aqui)</h5>
                 <br />
            </div>
        </div>
         <div class="row">
               
                <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                        <strong> Preencher todos os campos </strong>  
                            </div>
                            <div class="panel-body">
                                <form role="form" method="POST" action="cadastro.php">
    <br/>
    <div class="form-group input-group">
        <span class="input-group-addon"><i class="fa fa-circle-o-notch"></i></span>
        <input type="text" name="nome" class="form-control" placeholder="Seu nome" />
    </div>

    <div class="form-group input-group">
        <span class="input-group-addon">@</span>
        <input type="email" name="email" class="form-control" placeholder="Seu e-mail" />
    </div>

    <div class="form-group input-group">
        <span class="input-group-addon"><i class="fa fa-lock"></i></span>
        <input type="password" name="senha" class="form-control" placeholder="Crie uma senha (minimo 6 caracteres)" />
    </div>

    <div class="form-group input-group">
        <span class="input-group-addon"><i class="fa fa-lock"></i></span>
        <input type="password" name="repetir_senha" class="form-control" placeholder="Digite novamente a senha criada" />
    </div>

    <button type="submit" name="btn_finalizar" class="btn btn-success">Finalizar cadastro</button>
    <hr>
    <span> Ja possui cadastro ?</span> <a href="login.php">Clique aqui...</a>
</form>
                            </div>
                           
                        </div>
                    </div>    
        </div>
    </div>
 
</body>
</html>
