<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$erro = null;
$email = '';
$bancoIndisponivel = false;
$voltarParaResenhas = isset($_GET['return_to'])
    && is_string($_GET['return_to'])
    && $_GET['return_to'] === 'resenhas/index.php';

if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

try {
    require __DIR__ . '/config/conexao.php';
} catch (PDOException $e) {
    error_log($e->getMessage());
    $bancoIndisponivel = true;
    $erro = 'Não foi possível conectar ao banco de dados. Tente novamente mais tarde.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    $voltarParaResenhas = isset($_POST['return_to'])
        && is_string($_POST['return_to'])
        && $_POST['return_to'] === 'resenhas/index.php';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $erro = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } elseif (!$bancoIndisponivel) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
            $erro = 'Informe um e-mail válido e sua senha.';
        } else {
            try {
                $consulta = $pdo->prepare(
                    'SELECT id, nome, email, senha_hash, role FROM usuarios WHERE email = :email LIMIT 1'
                );
                $consulta->execute(['email' => $email]);
                $usuario = $consulta->fetch();

                if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['usuario'] = [
                        'id' => $usuario['id'],
                        'nome' => $usuario['nome'],
                        'email' => $usuario['email'],
                        'role' => $usuario['role'],
                    ];
                    $destino = $voltarParaResenhas
                        ? 'resenhas/index.php'
                        : ($usuario['role'] === 'admin' ? 'admin.php' : 'resenhas/index.php');
                    header('Location: ' . $destino);
                    exit;
                }

                $erro = 'E-mail ou senha inválidos.';
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $erro = 'Não foi possível realizar o login. Tente novamente mais tarde.';
            }
        }
    }
}

$valorEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Marca Página — resenhas, avaliações e recomendações de livros feitas por leitores apaixonados." />
        <meta name="author" content="Marca Página" />
        <title>Marca Página - Login</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
<body class="cadastro-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h4 class="text-center font-weight-light my-4">Login</h4></div>
                    <div class="card-body">
                        <?php if (!empty($mensagem)): ?>
                            <div class="alert alert-success" role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                        <?php if ($erro !== null): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                        <form method="post" action="login.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
                            <?php if ($voltarParaResenhas): ?>
                                <input type="hidden" name="return_to" value="resenhas/index.php" />
                            <?php endif; ?>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputEmail" name="email" type="email" placeholder="Email" autocomplete="email" value="<?= $valorEmail ?>" required />
                                <label for="inputEmail">Email</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputPassword" name="senha" type="password" placeholder="Senha" autocomplete="current-password" required />
                                <label for="inputPassword">Senha</label>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                <a class="small" href="cadastro.php">Não possui uma conta? Cadastre-se</a>
                                <button class="btn btn-primary" type="submit">Entrar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
