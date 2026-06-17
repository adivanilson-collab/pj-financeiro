<?php
session_start();
require_once 'DAO/TransacaoFinanceiraDAO.php';
require_once 'DAO/UtilDAO.php';

$dao = new TransacaoFinanceiraDAO();
$idUsuario = UtilDAO::UsuarioLogado();

// Carrega as transações do banco
$lista = $dao->CarregarTransacoesUsuario($idUsuario);

require_once '_head.php';
?>
<body>
    <?php include_once '_topo.php'; ?>
    <?php include_once '_menu.php'; ?>

    <div id="page-wrapper">
        <div id="page-inner">
            <h2>Consultar Transações</h2>
            <hr>

            <?php 
            // Exibe mensagem de sucesso se vier de uma exclusão ou cadastro
            if (isset($_GET['ret'])) {
                if ($_GET['ret'] == 1) {
                    echo '<div class="alert alert-success">Ação realizada com sucesso!</div>';
                } else if ($_GET['ret'] == -1) {
                    echo '<div class="alert alert-danger">Ocorreu um erro na operação.</div>';
                }
            }
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Tipo</th>
                            <th>Valor</th>
                            <th>Conta</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($lista) && is_array($lista)): ?>
                            <?php foreach ($lista as $v): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($v['data_transacao'])) ?></td>
                                    <td>
                                        <?= $v['tipo_transacao'] == 1 ? '<span class="label label-success">Entrada</span>' : '<span class="label label-danger">Saída</span>' ?>
                                    </td>
                                    <td>R$ <?= number_format($v['valor_transacao'], 2, ',', '.') ?></td>
                                    <td><?= htmlspecialchars($v['nome_banco'] ?? 'Não informada') ?></td>
                                    <td>
                                        <a href="TransExcluir_transacao.php?cod=<?= $v['id_transacao'] ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Deseja realmente excluir esta transação?')">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhuma transação encontrada.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php require_once '_footer.php'; ?>
</body>
</html>
