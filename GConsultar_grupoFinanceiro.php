<?php 
session_start(); // Essencial para o UtilDAO saber quem é o usuário
require_once 'DAO/GrupoFinanceiroDAO.php';
require_once 'DAO/UtilDAO.php'; 

$dao = new GrupoFinanceiroDAO();

// Atribui o ID do usuário logado através do UtilDAO
$idUsuario = UtilDAO::UsuarioLogado();

// Busca a lista de grupos vinculados a este usuário
$lista = $dao->CarregarGruposUsuario($idUsuario);

require_once '_head.php'; 
?>
<body>

<?php include_once '_topo.php'; ?>
<?php include_once '_menu.php'; ?>

<div id="page-wrapper">
    <div id="page-inner">

        <h2>Meus Grupos Financeiros</h2>
        <hr>

        <a href="GNovo_grupoFinanceiro.php" class="btn btn-success">+ Novo Grupo</a>
        <br><br>

        <?php 
        // Exibe mensagem de sucesso se vier do GEditar ou GExcluir
        if (isset($_GET['ret'])) {
            if ($_GET['ret'] == 1) {
                echo '<div class="alert alert-success">Ação realizada com sucesso!</div>';
            } else if ($_GET['ret'] == -1) {
                echo '<div class="alert alert-danger">Ocorreu um erro na operação.</div>';
            }
        }
        ?>

        <?php if (!empty($lista)) { ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Data Cadastro</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($lista as $l) { ?>
                    <tr>
                        <td><?= htmlspecialchars($l['nome_grupo']) ?></td>
                        <td><?= date("d/m/Y", strtotime($l['data_cadastro'])) ?></td>
                        <td><?= htmlspecialchars($l['descricao_grupo']) ?></td>
                        <td>
                            <!-- AJUSTADO: Aponta para GAtualizar para abrir a TELA de edição -->
                            <a href="GAtualizar_grupoFinanceiro.php?cod=<?= $l['id_grupo'] ?>" 
                               class="btn btn-primary btn-sm">Editar</a>

                            <a href="GExcluir_grupoFinanceiro.php?cod=<?= $l['id_grupo'] ?>" 
                               onclick="return confirm('Deseja realmente excluir este grupo?');"
                               class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="alert alert-info">Nenhum grupo financeiro cadastrado.</div>
        <?php } ?>

    </div>
</div>

<?php require_once '_footer.php'; ?> <!-- Ajustado para _footer.php conforme seu padrão -->
</body>
</html>
