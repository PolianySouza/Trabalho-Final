<?php
session_start();

if (empty($_SESSION['usuario']['id'])) {
    header('Location: ../login.php?return_to=resenhas%2Findex.php');
    exit;
}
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
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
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
                <div class="masthead-subheading">Bem-vindo!</div>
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
                        <li class="nav-item"><a class="nav-link" href="login.php">Sair</a></li>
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
                <form id="resenhaForm" action="processar_resenha.php" method="post">
                    <div class="form-group">
                        <label for="titulo">Título do Livro</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    <div class="form-group">
                        <label for="autor">Autor</label>
                        <input type="text" class="form-control" id="autor" name="autor" required>
                    </div>
                    <div class="form-group">
                        <label for="resenha">Resenha</label>
                        <textarea class="form-control" id="resenha" name="resenha" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Enviar Resenha</button>
                </form>
            </div>
        </section>

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>   
    </body>
</html>
