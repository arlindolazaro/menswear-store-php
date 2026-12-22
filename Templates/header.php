<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ModaMasculina</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="icons/css/all.css">
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel="stylesheet" href="fontawesome/css/all.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .navbar {
            background-color: #232e46;
        }

        .navbar-nav .nav-link {
            color: #ffffff;
            font-size: 18px;
        }

   

        .navbar-brand {
            color: #ffffff;
            font-size: 24px;
        }

        .mudar_cor_link {
            color: #ffffff !important;
        }
    </style>
</head>

<body>
    <?php
    $paginaActual = basename($_SERVER['PHP_SELF']);
    ?>
    <nav class="navbar navbar-expand-sm navbar-dark sticky-top" style="background-color: #1a2130;">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand font-weight-bold" href="/Projeto Final/index.php">Moda<span style="color: red;">Masculina</span></a>
            </div>
            <button class=" navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link <?php echo $paginaActual == 'posts.php' ? 'mudar_cor_link' : ''; ?>" href="/Projeto Final/posts.php">Posts</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $paginaActual == 'sobre.php' ? 'mudar_cor_link' : ''; ?>" href="/Projeto Final/sobre.php">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $paginaActual == 'loja.php' ? 'mudar_cor_link' : ''; ?>" href="/Projeto Final/loja.php">Loja</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $paginaActual == 'contacto.php' ? 'mudar_cor_link' : ''; ?>" href="/Projeto Final/contacto.php">Contacto</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $paginaActual == 'login.php' ? 'mudar_cor_link' : ''; ?>" href="/Projeto Final/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>