<?php include_once 'Templates/header.php'; ?>

<style>
    .list-inline-item a {
        background-color: #f0f0f0;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .img-fluid {
        width: 70%;
        height: 500px;
        display: block;
        margin: 0 auto;
    }

    .imagem-carrossel {
        max-width: 100%;
        height: 500px;
    }

    .carousel-caption {
        width: 650px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: rgba(0, 0, 0, 0.5);
        padding: 20px;
        color: white;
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

<div id="indicadores" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#indicadores" data-slide-to="0" class="active"></li>
        <li data-target="#indicadores" data-slide-to="1"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img class="d-block w-100 imagem-carrossel" src="Images/foto1.jpg" alt="Primeiro slide">
            <div class="carousel-caption d-none d-md-block">
                <h5 class="font-weight-bold">Tendências de Moda para Homens em 2024</h5>
                <p>Descubra as tendências de moda masculina que estão dominando as passarelas e as ruas neste ano. De cores vibrantes a cortes inovadores, saiba o que está em alta e como incorporar essas tendências ao seu estilo pessoal.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img class="d-block w-100 imagem-carrossel" src="Images/tel1.jpg" alt="Segundo slide">
            <div class="carousel-caption d-none d-md-block">
                <h5 class="font-weight-bold">Dicas de Estilo para Homens Altos</h5>
                <p>Ser alto tem suas vantagens, mas pode ser um desafio encontrar roupas que se ajustem perfeitamente. Neste artigo, aprenda dicas e truques de estilo para homens altos, desde a escolha das proporções certas até os melhores cortes de roupas para valorizar sua estatura.</p>
            </div>
        </div>
    </div>
</div>

<h1 style="font-weight: bold; text-align: center; margin-top: 20px;">Categorias</h1>
<hr style="width: 20%; border-color: #000; border-width: 2px; margin: auto;">
<div class="container-fluid">
    <div class="row justify-content-center" style="margin-top: 20px;">
        <div class="col-md-4" style="margin-bottom: 20px;">
            <a href="#" class="btn btn-info d-block feature-box">
                <h2>Tendências</h2>
                <p>Descubra as últimas tendências de moda masculina.</p>
            </a>
        </div>
        <div class="col-md-4" style="margin-bottom: 20px;">
            <a href="#" class="btn btn-info d-block feature-box">
                <h2>Dicas de Estilo</h2>
                <p>Aprenda truques para aprimorar seu estilo pessoal.</p>
            </a>
        </div>
        <div class="col-md-4" style="margin-bottom: 20px;">
            <a href="#" class="btn btn-info d-block feature-box">
                <h2>Estilo Atemporal</h2>
                <p>Descubra peças essenciais para um guarda-roupa.</p>
            </a>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="row">
        <div class="col-md-12 text-center">
            <h2 class="font-weight-bold mb-4">Tendências Atuais em Menswear Store</h2>
            <p>Explore as últimas tendências em moda masculina, desde cortes de cabelo até estilo de rua.</p>
        </div>
    </div>
</div>
<br>

<div class="container-fluid pt-5">
    <div class="row px-xl-5 pb-3">
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-file-alt text-primary m-0 mr-3"><i></i></h1>
                <h4 class="font-weight-semi-bold m-0">Publicações</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-envelope text-primary m-0 mr-2"></h1>
                <h4 class="font-weight-semi-bold m-0">Contacto</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-list-alt text-primary m-0 mr-3"></h1>
                <h4 class="font-weight-semi-bold m-0">Categorias</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="d-flex align-items-center border mb-4 feature-box" style="padding: 30px;">
                <h1 class="fa fa-user-shield text-primary m-0 mr-3"></h1>
                <h4 class="font-weight-semi-bold m-0">Administração</h4>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="row">
        <div class="col-md-12 text-center">
            <h2 class="font-weight-bold mb-4">Saiba Mais</h2>
            <p>Explore as últimas tendências em moda masculina, desde cortes de cabelo até estilo de rua.</p>
            <p>Aqui estão algumas outras informações sobre tendências atuais em moda masculina:</p>
            <ul class="list-inline">
                <li class="list-inline-item"><a href="#" class="text-decoration-none text-primary">Cores Vibrantes e Estampas Criativas</a></li>
                <li class="list-inline-item"><a href="#" class="text-decoration-none text-primary">Sustentabilidade e Moda Consciente</a></li>
                <li class="list-inline-item"><a href="#" class="text-decoration-none text-primary">Mix de Estilos</a></li>
                <li class="list-inline-item"><a href="#" class="text-decoration-none text-primary">Roupas Oversized</a></li>
                <li class="list-inline-item"><a href="#" class="text-decoration-none text-primary">Acessórios em Destaque</a></li>
            </ul>
        </div>
    </div>
</div>
<br>

<?php include_once 'Templates/footer.php'; ?>