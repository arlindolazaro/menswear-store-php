<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Menswear Store</title>
    <link rel="stylesheet" href="Public/css/bootstrap.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="Public/css/style.css"> -->
    <style>
        .error {
            color: red;
            font-size: 0.875em;
        }
    </style>
</head>

<body style="background: #f8f9fa;">
    <section class="vh-100">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card" style="border-radius: 1rem;">
                        <div class="card-body p-5 text-center">
                            <h2 class="fw-bold mb-2 text-primary">Cadastro</h2>
                            <p class="text-muted mb-5">Por favor, insira seus dados para se cadastrar!</p>
                            <form id="signupForm" action="Config/conexao1.php" method="POST" onsubmit="return validarFormulario()">
                                <div class="form-outline mb-4">
                                    <input type="text" name="username" id="signupName" class="form-control form-control-md" placeholder="Nome de usuário" required />
                                    <span id="nomeErro" class="error"></span>
                                </div>
                                <div class="form-outline mb-4">
                                    <input type="email" name="email" id="signupEmail" class="form-control form-control-md" placeholder="Email" required />
                                    <span id="emailErro" class="error"></span>
                                </div>
                                <div class="form-outline mb-4">
                                    <input type="password" name="password" id="signupPassword" class="form-control form-control-md" placeholder="Senha" minlength="8" required />
                                    <span id="senhaErro" class="error"></span>
                                </div>
                                <div class="form-outline mb-4">
                                    <input type="password" name="confirm_password" id="signupConfirmPassword" class="form-control form-control-md" placeholder="Confirmar senha" minlength="8" required />
                                    <span id="confirmarSenhaErro" class="error"></span>
                                </div>
                                <button class="btn btn-primary btn-md px-5" type="submit">Cadastrar</button>
                            </form>
                            <div>
                                <p class="mb-0">Já tem uma conta? <a href="login.php" class="text-primary fw-bold">Faça login aqui</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="Public/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="Templates/js/main.js"></script>
</body>

</html>