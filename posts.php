<?php
include 'Templates/header.php';
include_once 'Admin/data/conexao.php';
?>

<style>
    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
    }

    .feature-box {
        transition: all 0.3s ease;
    }

    .feature-box:hover {
        transform: translateY(-5px);
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
    }

    .feature-box h1,
    .feature-box h4 {
        transition: color 0.3s ease;
    }

    .feature-box:hover h1,
    .feature-box:hover h4 {
        color: #007bff;
    }
</style>

<section class="container my-5">
    <div class="text-center mb-4">
        <h3 class="section-title px-5 font-weight-bold"><span class="px-2">Últimas Postagens</span></h3>
    </div>
    <hr style="width: 20%; border-color: #000; border-width: 2px; margin: auto;">
    <br>
    <br>
    <div class="row">
        <?php
        include_once 'Admin/postagens/adicionar_post.php';
        include_once 'Admin/postagens/conexao_postagens.php';
        $sql = "SELECT * FROM posts ORDER BY data_publicacao DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card">
                        <?php if ($row['imagem']) { ?>
                            <img src="Admin/postagens/uploads/<?php echo $row['imagem']; ?>" class="card-img-top p-3" alt="blog-image" width="400" height="250">
                        <?php } ?>
                        <div class="card-body">
                            <h2><?php echo substr($row['titulo'], 0, 20) . "..."; ?></h2> <!-- A ideia aqui é diminuir o texto caso seja muito grande,para evitar estragar o card-->
                            <p class="card-text"><?php echo substr($row['conteudo'], 0, 40) . "..."; ?></p>
                            <div class="d-flex justify-content-between">
                                <p class="mb-0"><span class="badge badge-primary"><?php echo $row['categoria']; ?></span></p>
                                <p class="mb-0"><?php echo date('d/m/Y', strtotime($row['data_publicacao'])); ?></p>
                            </div>
                            <div class="d-flex align-items-center mt-3">
                                <img src="/Projeto Final/Images/avatar.png" class="rounded-circle mr-2" alt="author" width="40" height="40">
                                <p class="mb-0">By - <span><?php echo $row['nome_autor']; ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "Nenhuma postagem encontrada Docente.";
        }

        $conn->close();
        ?>
    </div>
</section>
<div class="container-fluid py-5 bg-light">
    <div class="row">
        <div class="col-md-12 text-center">
            <h2 class="font-weight-bold mb-4">Tendências Atuais em Moda Masculina</h2>
            <p>Explore as últimas tendências em moda masculina, desde cortes de cabelo até estilo de rua.</p>
        </div>
    </div>
</div>
<br>
<div class="container-fluid pt-5">
    <div class="row px-xl-5 pb-3">
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-check text-primary m-0 mr-3"><i></i></h1>
                <h4 class="font-weight-semi-bold m-0">Qualidade</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                <h4 class="font-weight-semi-bold m-0">Entrega</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                <h4 class="font-weight-semi-bold m-0">Devolução</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                <h4 class="font-weight-semi-bold m-0">Suporte</h4>
            </div>
        </div>
    </div>
</div>

<?php
include 'Templates/footer.php';
?>