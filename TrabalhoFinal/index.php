<?php
session_start();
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
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation-->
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
                        <li class="nav-item"><a class="nav-link" href="#como-funciona">Como Funciona</a></li>
                        <li class="nav-item"><a class="nav-link" href="#resenhas">Resenhas</a></li>
                        <li class="nav-item"><a class="nav-link" href="#sobre">Sobre</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Entrar</a></li>
                        <li class="nav-item"><a class="nav-link" href="cadastro.php">Comece aqui</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
        <header class="masthead">
            <div class="container">
                <div class="masthead-subheading">Bem-vindo ao Marca Página!</div>
                <div class="masthead-heading text-uppercase">Toda leitura deixa uma marca</div>
                <a class="btn btn-primary btn-xl text-uppercase" href="#resenhas">Explorar Resenhas</a>
            </div>
        </header>
        <!-- Como funciona-->
        <section class="page-section" id="como-funciona">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Como Funciona</h2>
                    <h3 class="section-subheading text-muted">Um lugar para descobrir o próximo livro da sua estante.</h3>
                </div>
                <div class="row text-center">
                    <div class="col-md-4">
                        <span class="fa-stack fa-4x">
                            <i class="fas fa-circle fa-stack-2x text-primary"></i>
                            <i class="fas fa-book-open fa-stack-1x fa-inverse"></i>
                        </span>
                        <h4 class="my-3">Resenhas Sinceras</h4>
                        <p class="text-muted">Cada livro é lido até o fim e avaliado com honestidade: prós, contras, ritmo, personagens e aquela sensação de virar a última página.</p>
                    </div>
                    <div class="col-md-4">
                        <span class="fa-stack fa-4x">
                            <i class="fas fa-circle fa-stack-2x text-primary"></i>
                            <i class="fas fa-star fa-stack-1x fa-inverse"></i>
                        </span>
                        <h4 class="my-3">Notas da Comunidade</h4>
                        <p class="text-muted">Você também dá a sua nota. As avaliações dos leitores se somam às nossas e ajudam a montar rankings por gênero, autor e época.</p>
                    </div>
                    <div class="col-md-4">
                        <span class="fa-stack fa-4x">
                            <i class="fas fa-circle fa-stack-2x text-primary"></i>
                            <i class="fas fa-bookmark fa-stack-1x fa-inverse"></i>
                        </span>
                        <h4 class="my-3">Listas e Recomendações</h4>
                        <p class="text-muted">Seleções temáticas, lançamentos, clássicos esquecidos e aquele livro certo para o seu momento de leitura.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Resenhas em destaque-->
        <section class="page-section bg-light" id="resenhas">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Resenhas em Destaque</h2>
                    <h3 class="section-subheading text-muted">Os livros mais comentados da nossa estante.</h3>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Resenha 1-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#resenhaModal1">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/1.jpg" alt="Capa do livro O Nome do Vento"z />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">O Nome do Vento</div>
                                <div class="portfolio-caption-subheading text-muted">Fantasia · 4,8 ★</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Resenha 2-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#resenhaModal2">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/2.jpg" alt="Capa do livro Cem Anos de Solidão" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Cem Anos de Solidão</div>
                                <div class="portfolio-caption-subheading text-muted">Realismo Mágico · 4,6 ★</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Resenha 3-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#resenhaModal3">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/3.jpg" alt="Capa do livro Sapiens" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Sapiens</div>
                                <div class="portfolio-caption-subheading text-muted">Não Ficção · 4,4 ★</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
                        <!-- Resenha 4-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#resenhaModal4">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/4.jpg" alt="Capa do livro Torto Arado" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Torto Arado</div>
                                <div class="portfolio-caption-subheading text-muted">Literatura Brasileira · 4,9 ★</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 mb-4 mb-sm-0">
                        <!-- Resenha 5-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#resenhaModal5">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/5.jpg" alt="Capa do livro A Menina que Roubava Livros" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">A Menina que Roubava Livros</div>
                                <div class="portfolio-caption-subheading text-muted">Drama · 4,5 ★</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <!-- Resenha 6-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#resenhaModal6">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><i class="fas fa-plus fa-3x"></i></div>
                                </div>
                                <img class="img-fluid" src="assets/img/portfolio/6.jpg" alt="Capa do livro Duna" />
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">Duna</div>
                                <div class="portfolio-caption-subheading text-muted">Ficção Científica · 4,7 ★</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a class="btn btn-primary btn-xl text-uppercase" href="<?= !empty($_SESSION['usuario']['id']) ? 'resenhas/index.php' : 'login.php?return_to=resenhas%2Findex.php' ?>">Faça a sua resenha!</a>
                </div>
            </div>
        </section>
        <!-- Sobre-->
        <section class="page-section" id="sobre">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Nossa História</h2>
                    <h3 class="section-subheading text-muted">De um blog de estante a uma comunidade de leitores.</h3>
                </div>
                <ul class="timeline">
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/1.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>2019</h4>
                                <h4 class="subheading">O Primeiro Capítulo</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Tudo começou com um caderno de anotações e a mania de escrever sobre cada livro terminado. O Marca Página nasceu como um blog simples, feito por dois leitores e muitas xícaras de café.</p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/2.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Março de 2020</h4>
                                <h4 class="subheading">A Estante Cresce</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Chegamos a cem resenhas publicadas. Criamos as primeiras listas temáticas e o sistema de notas por critérios: escrita, enredo, personagens e impacto.</p></div>
                        </div>
                    </li>
                    <li>
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/3.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Dezembro de 2021</h4>
                                <h4 class="subheading">A Comunidade Entra em Cena</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Leitores passaram a enviar suas próprias avaliações. Hoje, milhares de notas da comunidade ajudam a compor nossos rankings e a indicar o próximo livro de cada visitante.</p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/4.jpg" alt="..." /></div>
                        <div class="timeline-panel">
                            <div class="timeline-heading">
                                <h4>Julho de 2023</h4>
                                <h4 class="subheading">Marca Página 2.0</h4>
                            </div>
                            <div class="timeline-body"><p class="text-muted">Novo visual, busca por gênero, autor e ano, e um clube de leitura mensal. Tudo para que encontrar o livro certo fique mais fácil — e mais prazeroso.</p></div>
                        </div>
                    </li>
                    <li class="timeline-inverted">
                        <div class="timeline-image">
                            <h4>
                                Faça Parte
                                <br />
                                Da Nossa
                                <br />
                                História!
                            </h4>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Parceiros-->
        <div class="py-5">
            <div class="container">
                <div class="text-center mb-4">
                    <h3 class="section-subheading text-muted text-uppercase">Editoras Parceiras</h3>
                </div>
                <div class="row align-items-center text-center">
                    <div class="col-md-3 col-sm-6 my-3">
                        <span class="text-muted text-uppercase"><i class="fas fa-feather-pointed me-2"></i>Companhia</span>
                    </div>
                    <div class="col-md-3 col-sm-6 my-3">
                        <span class="text-muted text-uppercase"><i class="fas fa-book me-2"></i>Rocco</span>
                    </div>
                    <div class="col-md-3 col-sm-6 my-3">
                        <span class="text-muted text-uppercase"><i class="fas fa-bookmark me-2"></i>Intrínseca</span>
                    </div>
                    <div class="col-md-3 col-sm-6 my-3">
                        <span class="text-muted text-uppercase"><i class="fas fa-pen-nib me-2"></i>Todavia</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer-->
        <footer class="footer py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 text-lg-start">Copyright &copy; João Carvalho & Poliany Souza</div>
                    <div class="col-lg-4 my-3 my-lg-0">
                        <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Goodreads"><i class="fab fa-goodreads"></i></a>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="link-dark text-decoration-none me-3" href="#!">Política de Privacidade</a>
                        <a class="link-dark text-decoration-none" href="#!">Termos de Uso</a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Modais de Resenha-->
        <!-- Resenha 1 -->
        <div class="portfolio-modal modal fade" id="resenhaModal1" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Fechar" /></div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="modal-body">
                                    <h2 class="text-uppercase">O Nome do Vento</h2>
                                    <p class="item-intro text-muted">Patrick Rothfuss · Fantasia · 4,8 ★</p>
                                    <img class="img-fluid d-block mx-auto" src="assets/img/portfolio/1.jpg" alt="Capa do livro" />
                                    <p>Uma história contada pelo próprio protagonista, com a prosa mais lírica da fantasia moderna. Kvothe narra sua trajetória da trupe itinerante à Universidade, e a leitura flui como música. O ponto alto é a construção do mundo; o ponto baixo, o ritmo irregular do terço final. Imperdível para quem gosta de fantasia introspectiva.</p>
                                    <ul class="list-inline">
                                        <li><strong>Autor:</strong> Patrick Rothfuss</li>
                                        <li><strong>Gênero:</strong> Fantasia</li>
                                        <li><strong>Avaliado por:</strong> Ana Beatriz Lima</li>
                                    </ul>
                                    <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                        <i class="fas fa-xmark me-1"></i> Fechar Resenha
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Resenha 2 -->
        <div class="portfolio-modal modal fade" id="resenhaModal2" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Fechar" /></div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="modal-body">
                                    <h2 class="text-uppercase">Cem Anos de Solidão</h2>
                                    <p class="item-intro text-muted">Gabriel García Márquez · Realismo Mágico · 4,6 ★</p>
                                    <img class="img-fluid d-block mx-auto" src="assets/img/portfolio/2.jpg" alt="Capa do livro" />
                                    <p>A saga da família Buendía em Macondo é densa, circular e inesquecível. Os nomes repetidos intimidam no começo, mas a repetição é justamente o tema: o tempo que gira sobre si mesmo. Uma leitura que exige paciência e devolve muito mais do que cobra.</p>
                                    <ul class="list-inline">
                                        <li><strong>Autor:</strong> Gabriel García Márquez</li>
                                        <li><strong>Gênero:</strong> Realismo Mágico</li>
                                        <li><strong>Avaliado por:</strong> Rafael Nogueira</li>
                                    </ul>
                                    <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                        <i class="fas fa-xmark me-1"></i> Fechar Resenha
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Resenha 3 -->
        <div class="portfolio-modal modal fade" id="resenhaModal3" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Fechar" /></div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="modal-body">
                                    <h2 class="text-uppercase">Sapiens</h2>
                                    <p class="item-intro text-muted">Yuval Noah Harari · Não Ficção · 4,4 ★</p>
                                    <img class="img-fluid d-block mx-auto" src="assets/img/portfolio/3.jpg" alt="Capa do livro" />
                                    <p>Uma viagem da Revolução Cognitiva à era da informação, escrita com clareza e ousadia. As generalizações do autor merecem leitura crítica, mas como porta de entrada para a história da humanidade o livro é excelente — e rende boas discussões em clube de leitura.</p>
                                    <ul class="list-inline">
                                        <li><strong>Autor:</strong> Yuval Noah Harari</li>
                                        <li><strong>Gênero:</strong> Não Ficção</li>
                                        <li><strong>Avaliado por:</strong> Camila Souza</li>
                                    </ul>
                                    <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                        <i class="fas fa-xmark me-1"></i> Fechar Resenha
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Resenha 4 -->
        <div class="portfolio-modal modal fade" id="resenhaModal4" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Fechar" /></div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="modal-body">
                                    <h2 class="text-uppercase">Torto Arado</h2>
                                    <p class="item-intro text-muted">Itamar Vieira Junior · Literatura Brasileira · 4,9 ★</p>
                                    <img class="img-fluid d-block mx-auto" src="assets/img/portfolio/4.jpg" alt="Capa do livro" />
                                    <p>Duas irmãs, uma faca e o sertão da Bahia. O romance combina força narrativa e denúncia social sem jamais soar panfletário. A voz das mulheres do quilimbo é o grande achado do livro — e o motivo pelo qual ele merece o topo da nossa estante.</p>
                                    <ul class="list-inline">
                                        <li><strong>Autor:</strong> Itamar Vieira Junior</li>
                                        <li><strong>Gênero:</strong> Literatura Brasileira</li>
                                        <li><strong>Avaliado por:</strong> Ana Beatriz Lima</li>
                                    </ul>
                                    <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                        <i class="fas fa-xmark me-1"></i> Fechar Resenha
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Resenha 5 -->
        <div class="portfolio-modal modal fade" id="resenhaModal5" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Fechar" /></div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="modal-body">
                                    <h2 class="text-uppercase">A Menina que Roubava Livros</h2>
                                    <p class="item-intro text-muted">Markus Zusak · Drama · 4,5 ★</p>
                                    <img class="img-fluid d-block mx-auto" src="assets/img/portfolio/5.jpg" alt="Capa do livro" />
                                    <p>Uma narradora improvável — a própria Morte — conduz a história de Liesel na Alemanha nazista. A escrita fragmentada e poética funciona melhor em alguns capítulos do que em outros, mas o resultado é comovente sem ser piegas. Recomendado para quem gosta de histórias sobre o poder das palavras.</p>
                                    <ul class="list-inline">
                                        <li><strong>Autor:</strong> Markus Zusak</li>
                                        <li><strong>Gênero:</strong> Drama</li>
                                        <li><strong>Avaliado por:</strong> Rafael Nogueira</li>
                                    </ul>
                                    <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                        <i class="fas fa-xmark me-1"></i> Fechar Resenha
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Resenha 6 -->
        <div class="portfolio-modal modal fade" id="resenhaModal6" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="close-modal" data-bs-dismiss="modal"><img src="assets/img/close-icon.svg" alt="Fechar" /></div>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="modal-body">
                                    <h2 class="text-uppercase">Duna</h2>
                                    <p class="item-intro text-muted">Frank Herbert · Ficção Científica · 4,7 ★</p>
                                    <img class="img-fluid d-block mx-auto" src="assets/img/portfolio/6.jpg" alt="Capa do livro" />
                                    <p>Política, religião, ecologia e poder em um só planeta desértico. O início é lento e cheio de termos novos, mas a recompensa é uma das construções de mundo mais completas da ficção científica. Leia com o glossário à mão e sem pressa.</p>
                                    <ul class="list-inline">
                                        <li><strong>Autor:</strong> Frank Herbert</li>
                                        <li><strong>Gênero:</strong> Ficção Científica</li>
                                        <li><strong>Avaliado por:</strong> Camila Souza</li>
                                    </ul>
                                    <button class="btn btn-primary btn-xl text-uppercase" data-bs-dismiss="modal" type="button">
                                        <i class="fas fa-xmark me-1"></i> Fechar Resenha
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
