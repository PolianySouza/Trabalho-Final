<?php
session_start();

if (empty($_SESSION['usuario']['id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$erro = null;
$resenhas = [];
$totais = [
    'resenhas' => 0,
    'livros' => 0,
    'usuarios' => 0,
];
$bancoIndisponivel = false;
$nomeAdmin = isset($_SESSION['usuario']['nome']) && is_string($_SESSION['usuario']['nome'])
    ? $_SESSION['usuario']['nome']
    : 'Administrador';

if (isset($_SESSION['mensagem_admin'])) {
    $mensagem = $_SESSION['mensagem_admin'];
    unset($_SESSION['mensagem_admin']);
}

try {
    require __DIR__ . '/config/conexao.php';

    $consultaPermissao = $pdo->prepare('SELECT role FROM usuarios WHERE id = :id');
    $consultaPermissao->execute(['id' => $_SESSION['usuario']['id']]);
    if ($consultaPermissao->fetchColumn() !== 'admin') {
        http_response_code(403);
        exit('Acesso restrito a administradores.');
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $bancoIndisponivel = true;
    $erro = 'Não foi possível conectar ao banco de dados. Tente novamente mais tarde.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$bancoIndisponivel) {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    $acao = isset($_POST['acao']) && is_string($_POST['acao']) ? $_POST['acao'] : '';
    $idResenha = isset($_POST['id_resenha']) && is_string($_POST['id_resenha']) ? $_POST['id_resenha'] : '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $erro = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } elseif ($acao !== 'excluir_resenha') {
        $erro = 'Ação inválida.';
    } elseif (!ctype_digit($idResenha) || (int) $idResenha < 1) {
        $erro = 'Não foi possível identificar a resenha.';
    } else {
        try {
            $excluir = $pdo->prepare('DELETE FROM resenhas WHERE id = :id');
            $excluir->execute(['id' => (int) $idResenha]);

            if ($excluir->rowCount() === 0) {
                $erro = 'A resenha não existe ou já foi excluída.';
            } else {
                $_SESSION['mensagem_admin'] = 'Resenha excluída com sucesso.';
                header('Location: admin.php');
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível excluir a resenha. Tente novamente mais tarde.';
        }
    }
}

if (!$bancoIndisponivel) {
    try {
        $totais['resenhas'] = (int) $pdo->query('SELECT COUNT(*) FROM resenhas')->fetchColumn();
        $totais['livros'] = (int) $pdo->query('SELECT COUNT(*) FROM livros')->fetchColumn();
        $totais['usuarios'] = (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();

        $consultaResenhas = $pdo->query(
            'SELECT r.id, r.titulo, r.texto, r.nota, r.data_publicacao,
                    l.titulo AS livro_titulo, l.autor AS livro_autor,
                    u.nome AS usuario_nome, u.email AS usuario_email
             FROM resenhas r
             INNER JOIN livros l ON l.id = r.livro_id
             INNER JOIN usuarios u ON u.id = r.usuario_id
             ORDER BY r.data_publicacao DESC, r.id DESC
             LIMIT 100'
        );
        $resenhas = $consultaResenhas->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $bancoIndisponivel = true;
        $erro = 'Não foi possível carregar os dados administrativos.';
    }
}

$esc = static function ($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Painel administrativo do Marca Página." />
    <title>Administração — Marca Página</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="admin.php">Marca Página — Administração</a>
            <div class="d-flex align-items-center gap-3">
                <a class="nav-link text-white" href="index.php">Ver site</a>
                <form action="logout.php" method="post" onsubmit="return confirm('Tem certeza que deseja sair?');">
                    <input type="hidden" name="csrf_token" value="<?= $esc($_SESSION['csrf_token']) ?>" />
                    <button class="btn btn-outline-light btn-sm" type="submit">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="mb-4">
            <h1 class="h2">Painel administrativo</h1>
            <p class="text-muted mb-0">Bem-vindo, <?= $esc($nomeAdmin) ?>. Acompanhe os dados e gerencie as resenhas.</p>
        </div>

        <?php if (!empty($mensagem)): ?>
            <div class="alert alert-success" role="status"><?= $esc($mensagem) ?></div>
        <?php endif; ?>
        <?php if ($erro !== null): ?>
            <div class="alert alert-danger" role="alert"><?= $esc($erro) ?></div>
        <?php endif; ?>

        <section aria-label="Resumo do banco de dados" class="row g-3 mb-5">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Resenhas cadastradas</p>
                        <p class="display-6 mb-0"><?= $totais['resenhas'] ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Livros cadastrados</p>
                        <p class="display-6 mb-0"><?= $totais['livros'] ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Usuários cadastrados</p>
                        <p class="display-6 mb-0"><?= $totais['usuarios'] ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section aria-labelledby="resenhas-heading">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h3 mb-1" id="resenhas-heading">Gerenciar resenhas</h2>
                    <p class="text-muted mb-0">Exibindo até 100 publicações mais recentes.</p>
                </div>
            </div>

            <?php if (count($resenhas) === 0 && !$bancoIndisponivel): ?>
                <div class="alert alert-info" role="status">Ainda não há resenhas cadastradas.</div>
            <?php else: ?>
                <div class="table-responsive bg-white shadow-sm rounded">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Resenha</th>
                                <th scope="col">Livro</th>
                                <th scope="col">Usuário</th>
                                <th scope="col">Nota</th>
                                <th scope="col">Data</th>
                                <th scope="col">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resenhas as $resenha): ?>
                                <tr>
                                    <td>
                                        <strong><?= $esc($resenha['titulo']) ?></strong>
                                        <details class="mt-1">
                                            <summary>Ver texto</summary>
                                            <p class="mt-2 mb-0"><?= nl2br($esc($resenha['texto'])) ?></p>
                                        </details>
                                    </td>
                                    <td>
                                        <?= $esc($resenha['livro_titulo']) ?>
                                        <small class="d-block text-muted"><?= $esc($resenha['livro_autor']) ?></small>
                                    </td>
                                    <td>
                                        <?= $esc($resenha['usuario_nome']) ?>
                                        <small class="d-block text-muted"><?= $esc($resenha['usuario_email']) ?></small>
                                    </td>
                                    <td><?= $esc($resenha['nota']) ?>/5</td>
                                    <td><?= $esc(date('d/m/Y H:i', strtotime($resenha['data_publicacao']))) ?></td>
                                    <td>
                                        <form action="admin.php" method="post" onsubmit="return confirm('Tem certeza que deseja excluir esta resenha?');">
                                            <input type="hidden" name="csrf_token" value="<?= $esc($_SESSION['csrf_token']) ?>" />
                                            <input type="hidden" name="acao" value="excluir_resenha" />
                                            <input type="hidden" name="id_resenha" value="<?= (int) $resenha['id'] ?>" />
                                            <button class="btn btn-danger btn-sm" type="submit">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
