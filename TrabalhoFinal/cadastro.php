<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$erro = null;
$nome = '';
$email = '';
$bancoIndisponivel = false;

try {
    require __DIR__ . '/config/conexao.php';
} catch (PDOException $e) {
    error_log($e->getMessage());
    $bancoIndisponivel = true;
    $erro = 'Não foi possível conectar ao banco de dados. Tente novamente mais tarde.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = isset($_POST['nome']) && is_string($_POST['nome']) ? trim($_POST['nome']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';
    $confirmacao = isset($_POST['confirmar_senha']) && is_string($_POST['confirmar_senha'])
        ? $_POST['confirmar_senha']
        : '';
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $erro = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } elseif (!$bancoIndisponivel) {
        if (!preg_match('/^.{1,100}$/us', $nome)) {
            $erro = 'Informe um nome com até 100 caracteres.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $erro = 'Informe um e-mail válido com até 150 caracteres.';
        } elseif (strlen($senha) < 8) {
            $erro = 'A senha deve ter pelo menos 8 caracteres.';
        } elseif (!hash_equals($senha, $confirmacao)) {
            $erro = 'As senhas informadas não coincidem.';
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            try {
                $consulta = $pdo->prepare(
                    'INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)'
                );
                $consulta->execute([
                    'nome' => $nome,
                    'email' => $email,
                    'senha_hash' => $senhaHash,
                ]);
                $_SESSION['mensagem'] = 'Cadastro realizado. Entre com seu e-mail e senha.';
                header('Location: login.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $erro = 'Este e-mail já está cadastrado.';
                } else {
                    error_log($e->getMessage());
                    $erro = 'Não foi possível concluir o cadastro. Tente novamente mais tarde.';
                }
            }
        }
    }
}

$valorNome = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
$valorEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Marca Página — resenhas, avaliações e recomendações de livros feitas por leitores apaixonados." />
        <meta name="author" content="Marca Página" />
        <title>Marca Página - Cadastro</title>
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
                    <div class="card-header"><h4 class="text-center font-weight-light my-4">Cadastro</h4></div>
                    <div class="card-body">
                        <?php if ($erro !== null): ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                        <form method="post" action="cadastro.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputName" name="nome" type="text" placeholder="Usuário" autocomplete="name" maxlength="100" value="<?= $valorNome ?>" required />
                                <label for="inputName">Usuário</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputEmail" name="email" type="email" placeholder="Email" autocomplete="email" maxlength="150" value="<?= $valorEmail ?>" required />
                                <label for="inputEmail">Email</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputPassword" name="senha" type="password" placeholder="Senha" autocomplete="new-password" minlength="8" required />
                                <label for="inputPassword">Senha</label>
                            </div>
                            <div class="form-floating mb-3">    
                                <input class="form-control" id="inputConfirmPassword" name="confirmar_senha" type="password" placeholder="Confirme a senha" autocomplete="new-password" minlength="8" required />
                                <label for="inputConfirmPassword">Confirme a senha</label>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                <a class="small" href="login.php">Já possui uma conta? Faça login</a>
                                <button class="btn btn-primary" type="submit">Cadastrar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
