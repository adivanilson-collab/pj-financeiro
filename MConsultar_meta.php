<?php
session_start(); // Essencial para o UtilDAO identificar o usuário logado
require_once 'DAO/MetaFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php'; 

$dao = new MetaFinanceiraDAO();
$usuarioId = UtilDAO::UsuarioLogado();

// Carregar metas do usuário
$lista = $dao->CarregarMinhasMetas($usuarioId);

// Lógica de mensagens de retorno (caso venha de uma exclusão ou edição)
$ret = isset($_GET['ret']) ? $_GET['ret'] : null;

require_once '_head.php';
?>

<body>
<?php include_once '_topo.php'; ?>
<?php include_once '_menu.php'; ?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Minhas Metas Financeiras</h2>
        <hr>

        <?php
        // Exibe alertas de sucesso ou erro baseados no retorno da URL
        if ($ret == 1) {
            echo '<div class="alert alert-success">Operação realizada com sucesso!</div>';
        } else if ($ret == -1) {
            echo '<div class="alert alert-danger">Ocorreu um erro na operação.</div>';
        }
        ?>

        <?php if (is_array($lista) && count($lista) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Valor Meta</th>
                            <th>Valor Atual</th>
                            <th>Data Limite</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($lista as $l): ?>
                        <tr>
                            <td><?= htmlspecialchars($l['nome_meta']) ?></td>
                            <td>R$ <?= number_format($l['valor_meta'], 2, ',', '.') ?></td>
                            <td>R$ <?= number_format($l['valor_atual'], 2, ',', '.') ?></td>
                            <td><?= date('d/m/Y', strtotime($l['data_limite'])) ?></td>
                            <td>
                                <!-- Verifique se o nome da sua tela de edição é este mesmo -->
                                <a href="MAtualizar_meta.php?cod=<?= $l['id_meta'] ?>" class="btn btn-primary btn-sm">Editar</a>
                                
                                <a href="MExcluir_meta.php?cod=<?= $l['id_meta'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Deseja excluir esta meta?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Nenhuma meta encontrada.</div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '_footer.php'; ?> <!-- Ajustado para seu padrão com underline -->
</body>
</html>
