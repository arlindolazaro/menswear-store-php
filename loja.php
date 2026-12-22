<?php
include 'Templates/header.php';
include_once 'Admin/data/conexao.php';
?>

<div class="container-fluid py-5">
    <div class="row px-xl-5">
        <div class="col-lg-5 pb-5">
            <div id=" " class="carousel slide" data-ride="carousel">
                <div class="carousel-inner border">
                    <div class="carousel-item active">
                        <img class="w-100 h-100" src="Images/bolsa.jpeg" alt="">
                    </div>
                    <div class="carousel-item">
                        <img class="w-100 h-100" src="Images/bolsa1.jpeg" alt="">
                    </div>
                    <div class="carousel-item">
                        <img class="w-100 h-100" src="Images/bolsa3.jpeg" alt="">
                    </div>
                    <div class="carousel-item">
                        <img class="w-100 h-100" src="Images/bolsa4.jpeg" alt="">
                    </div>
                    <div class="carousel-item">
                        <img class="w-100 h-100" src="Images/bolsa5.jpeg" alt="">
                    </div>
                </div>
                <a class="carousel-control-prev" href="# " data-slide="prev">
                    <i class="fa fa-2x fa-angle-left text-dark"></i>
                </a>
                <a class="carousel-control-next" href="# " data-slide="next">
                    <i class="fa fa-2x fa-angle-right text-dark"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-7 pb-5">
            <h3 class="font-weight-bold ">Peças disponiveis</h3>
            <div class="d-flex mb-3">
                <div class="text-primary mr-2">
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star-half-alt"></small>
                    <small class="far fa-star"></small>
                </div>
                <small class="pt-1">(50 Avaliações)</small>
            </div>
            <h3 class="font-weight-semi-bold mb-4">80 500,00 MT</h3>
            <p class="mb-4">
                Volup erat ipsum diam elitr rebum et dolor. Est nonumy elitr erat diam stet sit clita ea.
                Sanc invidunt ipsum et, labore clita lorem magna lorem ut. Erat lorem duo dolor no sea nonumy.
                Accus labore stet, est lorem sit diam sea et justo, amet at lorem et eirmod ipsum diam et rebum
                kasd rebum.
            </p>
            <div class="d-flex mb-3">
                <p class="text-dark font-weight-bold font-weight-medium mb-0 mr-3">Tamanho:</p>
                <form>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-1" name="size">
                        <label class="custom-control-label" for="size-1">XS</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-2" name="size">
                        <label class="custom-control-label" for="size-2">S</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-3" name="size">
                        <label class="custom-control-label" for="size-3">M</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-4" name="size">
                        <label class="custom-control-label" for="size-4">L</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="size-5" name="size">
                        <label class="custom-control-label" for="size-5">XL</label>
                    </div>
                </form>
            </div>
            <div class="d-flex mb-4">
                <p class="text-dark font-weight-bold font-weight-medium mb-0 mr-3">Cores:</p>
                <form>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="color-1" name="color">
                        <label class="custom-control-label" for="color-1">Preto</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="color-2" name="color">
                        <label class="custom-control-label" for="color-2">Branco</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="color-3" name="color">
                        <label class="custom-control-label" for="color-3">Vermelho</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="color-4" name="color">
                        <label class="custom-control-label" for="color-4">Azul</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="color-5" name="color">
                        <label class="custom-control-label" for="color-5">Verde</label>
                    </div>
                </form>
            </div>
            <div class="d-flex align-items-center mb-4 pt-2">
                <div class="input-group quantity mr-3" style="width: 130px;">
                    <div class="input-group-btn">
                        <button class="btn btn-primary btn-minus"><i class="fa fa-minus"></i></button>
                    </div>
                    <input type="text" class="form-control bg-light text-center" value="1">
                    <div class="input-group-btn">
                        <button class="btn btn-primary btn-plus"><i class="fa fa-plus"></i></button>
                    </div>
                </div>
                <button class="btn btn-primary px-3"><i class="fa fa-shopping-cart mr-1"></i> Adicionar ao carrinho</button>
            </div>
            <div class="d-flex pt-2">
                <p class="text-dark font-weight-medium mb-0 mr-2">Compartilhar:</p>
                <div class="d-inline-flex">
                    <a class="text-dark px-2" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="text-dark px-2" href=""><i class="fab fa-twitter"></i></a>
                    <a class="text-dark px-2" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="text-dark px-2" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="row px-xl-5">
        <div class="col">
            <div class="nav nav-tabs justify-content-center border-secondary mb-4">
                <a class="nav-item nav-link active" data-toggle="tab" href="#tab-pane-1">Descrição</a>
                <a class="nav-item nav-link" data-toggle="tab" href="#tab-pane-2">Informação</a>
                <a class="nav-item nav-link" data-toggle="tab" href="#tab-pane-3">Avaliações (0)</a>
            </div>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-pane-1">
                    <h4 class="mb-3">Descrição do Produto</h4>
                    <p>
                        Descubra o estilo e elegância com nossa nova coleção de moda masculina. Cada peça é cuidadosamente selecionada para garantir conforto e sofisticação. Tecidos de alta qualidade e designs contemporâneos fazem parte da nossa linha exclusiva.
                    </p>
                    <p>
                        Esteja preparado para qualquer ocasião, seja um evento formal ou um passeio casual. Nossos produtos combinam modernidade e tradição, trazendo o melhor da moda masculina diretamente para o seu guarda-roupa.
                    </p>
                </div>
                <div class="tab-pane fade" id="tab-pane-2">
                    <h4 class="mb-3">Informações Adicionais</h4>
                    <p>
                        A qualidade é a nossa prioridade. Cada peça passa por um rigoroso controle de qualidade para assegurar que você tenha o melhor. Dos detalhes dos acabamentos aos cortes precisos, nossa coleção é feita para durar e impressionar.
                    </p>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item px-0">
                                    Materiais de alta qualidade, selecionados para durabilidade e conforto.
                                </li>
                                <li class="list-group-item px-0">
                                    Design contemporâneo que mantém a elegância clássica.
                                </li>
                                <li class="list-group-item px-0">
                                    Perfeito para ocasiões formais e informais.
                                </li>
                                <li class="list-group-item px-0">
                                    Atenção aos detalhes em cada costura e acabamento.
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item px-0">
                                    Disponível em diversos tamanhos para se adequar a todos os perfis.
                                </li>
                                <li class="list-group-item px-0">
                                    Cores e estilos variados para combinar com seu gosto pessoal.
                                </li>
                                <li class="list-group-item px-0">
                                    Fácil de cuidar e manter, mantendo sempre a aparência de novo.
                                </li>
                                <li class="list-group-item px-0">
                                    Feito com tecnologia de ponta para garantir o melhor ajuste.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-pane-3">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="mb-4">Outros comentários</h4>
                            <!-- Parte dos comentarios -->
                            <?php
                            include 'Admin/comentario/conexao_comentario.php';

                            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                $comment = $_POST['comment'];
                                $name = $_POST['name'];
                                $email = $_POST['email'];
                                $date = date("Y-m-d H:i:s");

                                try {
                                    $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
                                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                                    $stmt = $conn->prepare("INSERT INTO comentarios (nome, email, comentario, data) VALUES (?, ?, ?, ?)");
                                    $stmt->bindParam(1, $name);
                                    $stmt->bindParam(2, $email);
                                    $stmt->bindParam(3, $comment);
                                    $stmt->bindParam(4, $date);

                                    if ($stmt->execute()) {
                                        echo "<p class='text-success'>Comentário enviado com sucesso!</p>";
                                    } else {
                                        echo "<p class='text-danger'>Erro ao enviar o comentário: " . $conn->$error . "</p>";
                                    }
                                } catch (PDOException $e) {
                                    echo "<p class='text-danger'>Erro ao conectar: " . $e->getMessage() . "</p>";
                                }
                            }

                            try {
                                $conn = new PDO("mysql:host=$servidor;dbname=$dbname", $usuario, $senha);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                                $stmt = $conn->query("SELECT id, nome, comentario, data FROM comentarios");
                                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if (count($result) > 0) {
                                    foreach ($result as $row) {
                                        echo "<div class='media mb-4'>";
                                        echo "<img src='Images/avatar.png' alt='Image' class='img-fluid mr-3 mt-1' style='width: 45px;'>";
                                        echo "<div class='media-body'>";
                                        echo "<h6>{$row['nome']} <small> - <i>{$row['data']}</i></small></h6>";
                                        echo "<p>{$row['comentario']}</p>";
                                        echo "</div>";
                                        echo "</div>";
                                    }
                                } else {
                                    echo "<p>Nenhum comentário encontrado.</p>";
                                }
                            } catch (PDOException $e) {
                                echo "<p class='text-danger'>Erro ao conectar: " . $e->getMessage() . "</p>";
                            }

                            $conn = null;
                            ?>

                            <!-- FIM dos comentarios -->
                        </div>
                        <div class="col-md-6">
                            <h4 class="mb-4">Deixe um comentário</h4>
                            <small>Seu endereço de e-mail não será publicado. Os campos obrigatórios estão marcados com *</small>
                            <div class="d-flex my-3">
                                <p class="mb-0 mr-2">Sua avaliação * :</p>
                                <div class="text-primary">
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                            </div>
                            <form action="loja.php" method="POST">
                                <div class="form-group">
                                    <label for="comment">Comentário</label>
                                    <textarea id="comment" name="comment" cols="30" rows="5" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="name">Seu Nome *</label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Seu Email *</label>
                                    <input type="email" id="email" name="email" class="form-control" required>
                                </div>
                                <div class="form-group mb-0">
                                    <input type="submit" value="Enviar" class="btn btn-primary px-3">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include 'Templates/footer.php';
?>