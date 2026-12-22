<?php require_once "Templates/header.php";
include_once 'Admin/data/conexao.php';
include_once 'Admin/processa_formulario.php';
?>

<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h3 class="section-title px-5 font-weight-bold"><span class="px-2">Entre em Contato para Qualquer Dúvida</span></h3>
    </div>
    <hr style="width: 20%; border-color: #000; border-width: 2px; margin: auto;">
    <div class="row px-xl-5 mt-5">
        <div class="col-lg-7 mb-3">
            <form action="Admin/processa_formulario.php" method="POST">
                <div class="contact-form">
                    <div class="control-group">
                        <input type="text" class="form-control bg-secondary1" name="nome" placeholder="Nome" required/>
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input type="email" class="form-control bg-secondary1" name="email" placeholder="Email" required/>
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <input type="text" class="form-control bg-secondary1" name="assunto" placeholder="Assunto" required/>
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <textarea class="form-control bg-secondary1" rows="6" name="mensagem" placeholder="Mensagem" required style="resize:none" ></textarea>
                        <p class="help-block text-danger"></p>
                    </div>
                    <div>
                        <button class="btn btn-primary py-2 px-4" type="submit">Enviar</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-5 mb-3">
            <h5 class="font-weight-semi-bold mb-3 text-dark">Descubra Mais</h5>
            <p>
                Quer saber mais sobre nossas coleções ou precisar de ajuda para encontrar o visual perfeito? Entre em contato conosco hoje mesmo. Estamos aqui para responder a todas as suas perguntas e ajudá-lo a encontrar as peças ideais para complementar o seu estilo único.
            </p>
            <div class="d-flex flex-column mb-3">
                <h5 class="font-weight-semi-bold mb-3 text-dark">Nossa Localização</h5>
                <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>Matola, Maputo, Moçambique</p>
                <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>arlindolazaro@gmail.com</p>
                <p class="mb-2"><i class="fa fa-mobile-alt text-primary mr-3"></i>+258 86 530 4919</p>
            </div>
        </div>
    </div>
</div><br>
<?php require_once "Templates/footer.php"; ?>