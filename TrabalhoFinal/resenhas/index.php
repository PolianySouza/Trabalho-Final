<?php
    session_start();
    
    if (empty($_SESSION['usuario']['id'])) {
    header('Location: ../login.php?return_to=resenhas%2Findex.php');
    exit;
    }
    
    if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    $usuarioId = $_SESSION['usuario']['id'];
    $nomeUsuario = isset($_SESSION['usuario']['nome']) && is_string($_SESSION['usuario']['nome'])
        ? htmlspecialchars($_SESSION['usuario']['nome'], ENT_QUOTES, 'UTF-8')
        : 'leitor';
    $erro = null;
    $livros = [];
    $minhasResenhas = [];
    $livroId = '';
    $titulo = '';
    $texto = '';
    $nota = '';
    $resenhaEmEdicao = null;
    $idEdicao = null;
    $bancoIndisponivel = false;
    
    if (isset($_SESSION['mensagem_resenha'])) {
    $mensagem = $_SESSION['mensagem_resenha'];
    unset($_SESSION['mensagem_resenha']);
    }
    
    try {
    require __DIR__ . '/../config/conexao.php';
    } catch (PDOException $e) {
    error_log($e->getMessage());
    $bancoIndisponivel = true;
    $erro = 'Não foi possível conectar ao banco de dados. Tente novamente mais tarde.';
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$bancoIndisponivel) {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    $acao = isset($_POST['acao']) && is_string($_POST['acao']) ? $_POST['acao'] : '';
    $idPostado = isset($_POST['id']) && is_string($_POST['id']) ? $_POST['id'] : '';
    $livroId = isset($_POST['livro_id']) && is_string($_POST['livro_id']) ? $_POST['livro_id'] : '';
    $titulo = isset($_POST['titulo']) && is_string($_POST['titulo']) ? trim($_POST['titulo']) : '';
    $texto = isset($_POST['texto']) && is_string($_POST['texto']) ? trim($_POST['texto']) : '';
    $nota = isset($_POST['nota']) && is_string($_POST['nota']) ? $_POST['nota'] : '';
    
    if ($acao === 'editar' && ctype_digit($idPostado) && (int) $idPostado > 0) {
        $idEdicao = (int) $idPostado;
    }
    
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $erro = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } elseif ($acao === 'excluir') {
        if (!ctype_digit($idPostado) || (int) $idPostado < 1) {
            $erro = 'Não foi possível identificar a resenha para excluir.';
        } else {
            try {
                $excluir = $pdo->prepare(
                    'DELETE FROM resenhas WHERE id = :id AND usuario_id = :usuario_id'
                );
                $excluir->execute([
                    'id' => (int) $idPostado,
                    'usuario_id' => $usuarioId,
                ]);
    
                if ($excluir->rowCount() === 0) {
                    $erro = 'Resenha não encontrada ou você não tem permissão para excluí-la.';
                } else {
                    $_SESSION['mensagem_resenha'] = 'Resenha excluída com sucesso.';
                    header('Location: index.php#minhas-resenhas');
                    exit;
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $erro = 'Não foi possível excluir a resenha. Tente novamente mais tarde.';
            }
        }
    } elseif ($acao !== 'criar' && $acao !== 'editar') {
        $erro = 'Ação inválida.';
    } elseif ($acao === 'editar' && $idEdicao === null) {
        $erro = 'Não foi possível identificar a resenha para editar.';
    } elseif (!ctype_digit($livroId) || (int) $livroId < 1) {
        $erro = 'Escolha um livro da lista.';
    } elseif ($titulo === '' || !preg_match('/^.{1,200}$/us', $titulo)) {
        $erro = 'Informe um título de resenha com até 200 caracteres.';
    } elseif ($texto === '') {
        $erro = 'Escreva o texto da sua resenha.';
    } elseif (!preg_match('/^(?:[0-4](?:\\.[0-9])?|5(?:\\.0)?)$/', $nota)) {
        $erro = 'Informe uma nota entre 0 e 5, com no máximo uma casa decimal.';
    } else {
        try {
            $consultaLivro = $pdo->prepare('SELECT id FROM livros WHERE id = :id');
            $consultaLivro->execute(['id' => (int) $livroId]);
    
            if (!$consultaLivro->fetch()) {
                $erro = 'O livro selecionado não está disponível. Escolha outro.';
            } elseif ($acao === 'criar') {
                $inserir = $pdo->prepare(
                    'INSERT INTO resenhas (livro_id, usuario_id, titulo, texto, nota)
                     VALUES (:livro_id, :usuario_id, :titulo, :texto, :nota)'
                );
                $inserir->execute([
                    'livro_id' => (int) $livroId,
                    'usuario_id' => $usuarioId,
                    'titulo' => $titulo,
                    'texto' => $texto,
                    'nota' => $nota,
                ]);
                $_SESSION['mensagem_resenha'] = 'Sua resenha foi cadastrada com sucesso.';
                header('Location: index.php#minhas-resenhas');
                exit;
            } else {
                $verificarPropriedade = $pdo->prepare(
                    'SELECT id FROM resenhas WHERE id = :id AND usuario_id = :usuario_id'
                );
                $verificarPropriedade->execute([
                    'id' => $idEdicao,
                    'usuario_id' => $usuarioId,
                ]);
    
                if (!$verificarPropriedade->fetch()) {
                    $erro = 'Resenha não encontrada ou você não tem permissão para editá-la.';
                } else {
                    $atualizar = $pdo->prepare(
                        'UPDATE resenhas
                         SET livro_id = :livro_id, titulo = :titulo, texto = :texto, nota = :nota
                         WHERE id = :id AND usuario_id = :usuario_id'
                    );
                    $atualizar->execute([
                        'livro_id' => (int) $livroId,
                        'titulo' => $titulo,
                        'texto' => $texto,
                        'nota' => $nota,
                        'id' => $idEdicao,
                        'usuario_id' => $usuarioId,
                    ]);
                    $_SESSION['mensagem_resenha'] = 'Resenha atualizada com sucesso.';
                    header('Location: index.php#minhas-resenhas');
                    exit;
                }
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível salvar a resenha. Tente novamente mais tarde.';
        }
    }
    }
    
    if (isset($_GET['editar']) && is_string($_GET['editar']) && ctype_digit($_GET['editar'])) {
    $idEdicao = (int) $_GET['editar'];
    }
    
    if (!$bancoIndisponivel) {
    try {
        $livros = $pdo->query('SELECT id, titulo, autor FROM livros ORDER BY titulo')->fetchAll();
    
        $consultaResenhas = $pdo->prepare(
            'SELECT r.id, r.livro_id, r.titulo, r.texto, r.nota, r.data_publicacao,
                    l.titulo AS livro_titulo, l.autor AS livro_autor
             FROM resenhas r
             INNER JOIN livros l ON l.id = r.livro_id
             WHERE r.usuario_id = :usuario_id
             ORDER BY r.data_publicacao DESC, r.id DESC'
        );
        $consultaResenhas->execute(['usuario_id' => $usuarioId]);
        $minhasResenhas = $consultaResenhas->fetchAll();
    
        if ($idEdicao !== null) {
            $consultaEdicao = $pdo->prepare(
                'SELECT id, livro_id, titulo, texto, nota
                 FROM resenhas WHERE id = :id AND usuario_id = :usuario_id'
            );
            $consultaEdicao->execute([
                'id' => $idEdicao,
                'usuario_id' => $usuarioId,
            ]);
            $resenhaEmEdicao = $consultaEdicao->fetch();
    
            if (!$resenhaEmEdicao) {
                $idEdicao = null;
                $erro = 'Resenha não encontrada ou você não tem permissão para editá-la.';
            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $erro !== null) {
                $resenhaEmEdicao['livro_id'] = $livroId;
                $resenhaEmEdicao['titulo'] = $titulo;
                $resenhaEmEdicao['texto'] = $texto;
                $resenhaEmEdicao['nota'] = $nota;
            }
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $bancoIndisponivel = true;
        $erro = 'Não foi possível carregar suas resenhas. Tente novamente mais tarde.';
    }
    }
    
    $valorTitulo = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
    $valorTexto = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Marca Página — resenhas, avaliações e recomendações de livros feitas por leitores apaixonados." />
        <meta name="author" content="Marca Página" />
        <title>Marca Página — Resenhas e Avaliações de Livros</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="../css/styles.css" rel="stylesheet" />
    </head>
    <body id="page-top">

        <header class="masthead">
            <div class="container">
                <div class="masthead-subheading">Bem-vindo, <?= $nomeUsuario ?>!</div>
                <div class="masthead-heading text-uppercase">Resenhas e Avaliações de Livros</div>
                <a class="btn btn-primary btn-xl text-uppercase" href="#resenhas">Adicionar resenhas</a>
            </div>
        </header>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="#page-top">
                    <i class="fas fa-bookmark me-1"></i> Marca Página
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Abrir menu">
                    Menu
                    <i class="fas fa-bars ms-1"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                        <li class="nav-item">
                            <form class="m-0" action="../logout.php" method="post" onsubmit="return confirm('Tem certeza que deseja sair?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
                                <button class="nav-link border-0 bg-transparent text-uppercase" type="submit">Sair</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <section class="page-section bg-light" id="resenhas">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Adicionar Resenha</h2>
                    <h3 class="section-subheading text-muted">Compartilhe sua opinião sobre o livro que você leu.</h3>
                </div>
                <?php if ($erro !== null && $idEdicao === null): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if (count($livros) === 0 && !$bancoIndisponivel): ?>
                    <div class="alert alert-info" role="status">Não há livros cadastrados para avaliar.</div>
                <?php endif; ?>
                <form id="resenhaForm" action="index.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
                    <div class="form-group mb-3">
                        <label for="livro_id">Livro</label>
                        <select class="form-control" id="livro_id" name="livro_id" required>
                            <option value="">Escolha um livro</option>
                            <?php foreach ($livros as $livro): ?>
                                <option value="<?= (int) $livro['id'] ?>" <?= (string) $livro['id'] === $livroId ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($livro['titulo'] . ' — ' . $livro['autor'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="titulo">Título da resenha</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="200" value="<?= $valorTitulo ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="texto">Resenha</label>
                        <textarea class="form-control" id="texto" name="texto" rows="5" required><?= $valorTexto ?></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nota">Nota (0 a 5)</label>
                        <input type="number" class="form-control" id="nota" name="nota" min="0" max="5" step="0.1" value="<?= htmlspecialchars($nota, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" <?= count($livros) === 0 || $bancoIndisponivel ? 'disabled' : '' ?>>Enviar Resenha</button>
                </form>
            </div>
        </section>
        <section class="page-section" id="minhas-resenhas">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Minhas Resenhas</h2>
                    <h3 class="section-subheading text-muted">Consulte e gerencie as resenhas que você publicou.</h3>
                </div>
                <?php if (!empty($mensagem)): ?>
                    <div class="alert alert-success" role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if ($erro !== null && $idEdicao !== null): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if (count($minhasResenhas) === 0 && !$bancoIndisponivel): ?>
                    <p class="text-muted">Você ainda não cadastrou nenhuma resenha.</p>
                <?php endif; ?>

                <?php foreach ($minhasResenhas as $resenha): ?>
                    <article class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($resenha['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <h4 class="h5"><?= htmlspecialchars($resenha['livro_titulo'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($resenha['livro_autor'], ENT_QUOTES, 'UTF-8') ?></h4>
                            <p class="text-muted">
                                Nota: <?= htmlspecialchars((string) $resenha['nota'], ENT_QUOTES, 'UTF-8') ?>/5
                                · Publicada em <?= htmlspecialchars(date('d/m/Y H:i', strtotime($resenha['data_publicacao'])), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p><?= nl2br(htmlspecialchars($resenha['texto'], ENT_QUOTES, 'UTF-8')) ?></p>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-primary" href="index.php?editar=<?= (int) $resenha['id'] ?>#minhas-resenhas">Editar</a>
                                <form action="index.php#minhas-resenhas" method="post" onsubmit="return confirm('Tem certeza que deseja excluir esta resenha?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
                                    <input type="hidden" name="acao" value="excluir" />
                                    <input type="hidden" name="id" value="<?= (int) $resenha['id'] ?>" />
                                    <button class="btn btn-danger" type="submit">Excluir</button>
                                </form>
                            </div>

                            <?php if ($resenhaEmEdicao && (int) $resenhaEmEdicao['id'] === (int) $resenha['id']): ?>
                                <hr />
                                <h4 class="h5">Editar resenha</h4>
                                <form action="index.php#minhas-resenhas" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
                                    <input type="hidden" name="acao" value="editar" />
                                    <input type="hidden" name="id" value="<?= (int) $resenha['id'] ?>" />
                                    <div class="form-group mb-3">
                                        <label for="livro_edicao_<?= (int) $resenha['id'] ?>">Livro</label>
                                        <select class="form-control" id="livro_edicao_<?= (int) $resenha['id'] ?>" name="livro_id" required>
                                            <option value="">Escolha um livro</option>
                                            <?php foreach ($livros as $livro): ?>
                                                <option value="<?= (int) $livro['id'] ?>" <?= (string) $livro['id'] === (string) $resenhaEmEdicao['livro_id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($livro['titulo'] . ' — ' . $livro['autor'], ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="titulo_edicao_<?= (int) $resenha['id'] ?>">Título da resenha</label>
                                        <input class="form-control" id="titulo_edicao_<?= (int) $resenha['id'] ?>" name="titulo" type="text" maxlength="200" value="<?= htmlspecialchars($resenhaEmEdicao['titulo'], ENT_QUOTES, 'UTF-8') ?>" required />
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="texto_edicao_<?= (int) $resenha['id'] ?>">Resenha</label>
                                        <textarea class="form-control" id="texto_edicao_<?= (int) $resenha['id'] ?>" name="texto" rows="5" required><?= htmlspecialchars($resenhaEmEdicao['texto'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="nota_edicao_<?= (int) $resenha['id'] ?>">Nota (0 a 5)</label>
                                        <input class="form-control" id="nota_edicao_<?= (int) $resenha['id'] ?>" name="nota" type="number" min="0" max="5" step="0.1" value="<?= htmlspecialchars((string) $resenhaEmEdicao['nota'], ENT_QUOTES, 'UTF-8') ?>" required />
                                    </div>
                                    <button class="btn btn-primary" type="submit">Salvar alterações</button>
                                    <a class="btn btn-secondary" href="index.php#minhas-resenhas">Cancelar</a>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="../js/scripts.js"></script>

    </body>
</html>
