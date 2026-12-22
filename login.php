<?php 
require_once 'Config/conexao.php'
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Moda Masculina</title>
    <link rel="stylesheet" href="Public/css/bootstrap.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="Public/css/style.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .btn-back {
            color: #6c757d;
            background-color: transparent;
            border-color: #6c757d;
            border-radius: 0.5rem;
            transition: all 0.3s ease-in-out;
        }

        .btn-back:hover {
            color: #fff;
            background-color: #6c757d;
            border-color: #6c757d;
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
                            <h2 class="fw-bold mb-2 text-primary">Login</h2>

                            <p class="text-muted mb-5">Por favor, insira seu login e senha!</p>
                            <form action="Config/conexao.php" method="POST">
                                <div class="form-outline mb-4">
                                    <input type="email" name="loginEmail" class="form-control form-control-md" placeholder="Email" />
                                </div>
                                <div class="form-outline mb-4">
                                    <input type="password" name="loginPassword" class="form-control form-control-md" placeholder="Senha" />
                                </div>
                                <?php
                                if (isset($_SESSION["error_message"])) {
                                    echo '<p class="text-danger mb-3">' . $_SESSION["error_message"] . '</p>';
                                    unset($_SESSION["error_message"]);
                                }
                                ?>
                                <p class="small mb-4"><a class="text-muted" href="#!">Esqueceu a senha?</a></p>
                                <button class="btn btn-primary btn-md px-4" type="submit">Login</button>
                            </form>
                            <div class="mt-3">
                                <p class="mb-0">Não tem uma conta? <a href="signup.php" class="text-primary fw-bold">Cadastre-se aqui</a></p>
                            </div>
                            <div class="mt-3">
                                <a href="index.php" class="btn btn-back btn-sm"><i class="fas fa-arrow-left me-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- <script>
        alert('Para entrar como Admin use: arlindolazaro@gmail.com; Senha:1234');
    </script> -->
</body>

</html>