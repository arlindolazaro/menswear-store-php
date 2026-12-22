<?php
include 'Templates/header.php';
?>
<h1 style="font-weight: bold; text-align: center; padding: 15px;">Sobre Nós</h1>
<hr style="width: 20%; border-color: #000; border-width: 2px; margin: auto;">
<section class="container mt-5" style="background-color: #f2f2f2; padding: 20px; border-radius: 10px;">
    <div class="row">
        <div class="col-md-6">
            <h2 style="font-weight: bold;">Criador do Blog</h2>
            <p style="text-align: justify;">
                Arlindo Lázaro Cau Júnior, um jovem visionário de 21 anos, é o cérebro por trás do sucesso da ModaMasculina. Com sua mente empreendedora desde tenra idade, Arlindo transformou sua paixão pela moda masculina em um império multimilionário. Atualmente, ele é um estudante brilhante de Engenharia de Tecnologias e Sistemas de Informação (ETSI) na renomada Universidade Joaquim Chissano (UJC).
            </p>
            <p style="text-align: justify;">
                Apesar de sua juventude, Arlindo já é reconhecido como um líder inspirador na indústria da moda, com uma visão estratégica que o levou a criar um blog que não apenas vende roupas, mas também define tendências e influencia o estilo masculino globalmente.
            </p>
            <h2 style="font-weight: bold;">Sobre Nossa Empresa</h2>
            <p style="text-align: justify;">
                ModaMasculina é uma marca de moda masculina fundada em 2024 que se dedica a oferecer roupas de alta qualidade, combinando estilo e conforto para homens modernos. Nossa missão é proporcionar uma experiência de compra excepcional, desde a seleção de produtos até o serviço pós-venda.
            </p>
            <h2 style="font-weight: bold;">Nossas Qualidades</h2>
            <p style="text-align: justify;">Na ModaMasculina, nos orgulhamos de:</p>
            <ul style="margin-left: 15px;">
                <li style="text-align: justify;">Oferecer uma ampla variedade de roupas masculinas, desde roupas casuais até peças formais elegantes.</li>
                <li style="text-align: justify;">Utilizar materiais de alta qualidade e técnicas de fabricação de ponta para garantir durabilidade e conforto.</li>
                <li style="text-align: justify;">Proporcionar um atendimento ao cliente excepcional, com uma equipe dedicada a atender às necessidades de nossos clientes.</li>
                <li style="text-align: justify;">Estar sempre atualizados com as últimas tendências da moda masculina, oferecendo coleções que refletem o estilo contemporâneo.</li>
            </ul>
        </div>

        <div class="col-md-6">
            <div class="carousel slide" data-ride="carousel">
                <div class="carousel-inner border" style="border-radius: 10px;">
                    <div class="carousel-item active ">
                        <img class="d-block w-100" src="Images/sobre1.jpg" alt="">
                    </div>
                    <div class="carousel-item">
                        <img class="d-block w-100" src="Images/sobre.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<h1 style="font-weight: bold; text-align: center; padding: 15px;">Perguntas Frequentes</h1>
<hr style="width: 20%; border-color: #000; border-width: 2px; margin: auto;">
<section class="container mt-5" style="background-color: #f2f2f2; padding: 20px; border-radius: 10px;">
    <div class="accordion" id="faqAccordion">
        <div class="card">
            <div class="card-header" id="pergunta1">
                <h5 class="mb-0">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Como faço para fazer um pedido?
                    </button>
                </h5>
            </div>

            <div id="collapseOne" class="collapse show" aria-labelledby="pergunta1" data-parent="#faqAccordion">
                <div class="card-body">
                    Para fazer um pedido, basta navegar pela nossa loja online, selecionar os itens que deseja comprar e seguir as instruções de checkout. Se preferir, também oferecemos assistência para pedidos por telefone através do número +258 86 530 4919.
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header" id="pergunta2">
                <h5 class="mb-0">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        Vocês oferecem entregas grátis?
                    </button>
                </h5>
            </div>
            <div id="collapseTwo" class="collapse" aria-labelledby="pergunta2" data-parent="#faqAccordion">
                <div class="card-body">
                    Sim, oferecemos entregas grátis para pedidos acima de um determinado valor. Verifique nossa página de política de entregas para mais detalhes ou entre em contato conosco para mais informações.
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header" id="pergunta3">
                <h5 class="mb-0">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        Como posso acompanhar meu pedido?
                    </button>
                </h5>
            </div>
            <div id="collapseThree" class="collapse" aria-labelledby="pergunta3" data-parent="#faqAccordion">
                <div class="card-body">
                    Após realizar um pedido conosco, você receberá um e-mail com informações de rastreamento assim que seu pedido for enviado. Além disso, você também pode acompanhar o status do seu pedido através da sua conta em nosso site.
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header" id="pergunta4">
                <h5 class="mb-0">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        Vocês aceitam devoluções?
                    </button>
                </h5>
            </div>
            <div id="collapseFour" class="collapse" aria-labelledby="pergunta4" data-parent="#faqAccordion">
                <div class="card-body">
                    Sim, aceitamos devoluções dentro de um determinado período após a compra, desde que os itens estejam em sua condição original e respeitem nossa política de devolução. Consulte nossa página de política de devolução para obter mais informações.
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header" id="pergunta5">
                <h5 class="mb-0">
                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        Posso cancelar meu pedido?
                    </button>
                </h5>
            </div>
            <div id="collapseFive" class="collapse" aria-labelledby="pergunta5" data-parent="#faqAccordion">
                <div class="card-body">
                    Sim, você pode cancelar seu pedido antes que ele seja enviado. Entre em contato conosco o mais rápido possível para solicitar o cancelamento.
                </div>
            </div>
        </div>
    </div>
</section>
<br>
<br>
<?php
include 'Templates/footer.php';
?>