<?php
session_start();
include 'conexion.php';

// Usar el carrito real de la sesión
$carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];

$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
     <link rel="icon" type="image/png" href="../img/T.O.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carrito de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #1c1c1c;
            color: #e0e0e0;
            scroll-behavior: smooth;
           zoom: 0.6;

        }
        header {
            background: transparent !important;
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: background-color 0.3s ease;
        }
        header.transparent {
            background-color: transparent !important;
        }
        header.solid {
            background-color: #1c1c1c !important;
        }
        
        /* Estilos del menú replicados */
        header .container-fluid {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem;
        }
        .navbar-brand.blend-logo {
            font-weight: 600;
            letter-spacing: 3px;
            font-size: 4rem;
        }
        .nav-link {
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            color: #E0E0E0 !important;
            transition: color 0.3s ease;
            padding: 2rem 3rem !important;
        }
        .btn-book-now {
            background-color: #A38C6C;
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 25px 50px;
            transition: all 0.3s ease;
            font-size: 1.4rem;
        }
        .nav-link:hover {
            color: #C7A86D !important;
        }
        .btn-book-now:hover {
            background-color: #8C7B5D;
            transform: scale(1.05);
        }

        .navbar-brand span {
            font-weight: 600;
            letter-spacing: 1px;
        }
        .btn-primary {
            background-color: #c7a86d;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #b08f56;
            transform: scale(1.05);
        }
        .btn-outline-light:hover {
            background-color: #f1f1f1;
            color: #000;
        }
        h1, h2, h3, h4 {
            font-family: inherit;
        }
        section {
            padding: 6rem 0;
        }
        .accent {
            color: #c7a86d;
        }
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Estilos del body y main */
        #inicio {
            background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.85)), url('../img/one.jpg') center/cover no-repeat;
            color: white;
            text-align: center;
            min-height: 200vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        #inicio h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* Estilos específicos para el carrito */
        .carrito-container {
            background-color: rgba(42, 42, 42, 0.9); /* Fondo semitransparente para que se vea la imagen */
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .table-responsive {
            background-color: transparent !important;
        }
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: rgba(255, 255, 255, 0.05);
        }
        .table-bordered > :not(caption) > * {
            border-color: rgba(255, 255, 255, 0.1);
        }
        .table thead th {
            color: #c7a86d;
            border-color: #c7a86d;
        }
        .alert-info {
            background-color: #403628;
            border-color: #7a6649;
            color: #e0e0e0;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .btn-success {
            background-color: #c7a86d;
            border-color: #c7a86d;
            color: #fff;
        }
        .btn-success:hover {
            background-color: #b08f56;
            border-color: #a07d4b;
        }
        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
        }
        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff;
        }
        @media (max-width: 991px) {
  #menuNav {
    background: rgba(0,0,0,0.9);
    padding: 2rem;
    border-radius: 10px;
  }

  #menuNav .nav-link {
    font-size: 1.5rem;
    padding: 1rem 0;
    color: #fff !important;
  }

  #menuNav .nav-item {
    text-align: center;
  }}

    </style>
</head>
<body>
<header class="p-3 transparent navbar navbar-expand-lg fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index2.php" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
      BLEND
    </a>

    <!-- Botón colapsable para móviles -->
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Menú colapsable -->
    <div class="collapse navbar-collapse justify-content-end" id="menuNav">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item"><a href="index2.php" class="nav-link text-white">INICIO</a></li>
        <li class="nav-item"><a href="ver_turno.php" class="nav-link text-white">VER TURNO</a></li>
        <li class="nav-item"><a href="historial.php" class="nav-link text-white">HISTORIAL</a></li>
        <li class="nav-item"><a href="tienda.php" class="nav-link text-white">TIENDA</a></li>
        <li class="nav-item"><a href="historial_compras.php" class="nav-link text-white">HISTORIAL COMPRAS</a></li>
      </ul>

      <ul class="navbar-nav text-center mt-2 mt-lg-0">
        <li class="nav-item me-2">
          <a href="carrito.php" class="btn btn-outline-light w-100 position-relative">
            <i class="fa-solid fa-cart-shopping accent"></i>
          </a>
        </li>

        <?php if (isset($_SESSION['usuario_nombre'])): ?>
          <li class="nav-item mt-2 mt-lg-0">
            <div class="dropdown">
              <button class="btn btn-primary w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="cerrar_sesion.php">Cerrar sesión</a></li>
              </ul>
            </div>
          </li>
        <?php else: ?>
          <li class="nav-item mt-2 mt-lg-0">
            <a href="login.php" class="btn btn-primary w-100 mb-2">LOGIN</a>
          </li>
          <li class="nav-item mt-2 mt-lg-0">
            <a href="registro.php" class="btn btn-book-now w-100">REGISTRARSE</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</header>


<section id="inicio" class="d-flex flex-column justify-content-center align-items-center text-center fade-in">
    <main class="container">
        <h2 class="text-center fw-bold my-5 accent">
            <i class="fa fa-shopping-cart me-3"></i>Mi Carrito
        </h2>
        
        <?php if (count($carrito) > 0): ?>
            <div class="carrito-container p-4 rounded shadow mb-4">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle text-white">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($carrito as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nombre']) ?></td>
                                <td><?= $item['cantidad'] ?></td>
                                <td>$<?= number_format($item['precio'], 0, ',', '.') ?></td>
                                <td>$<?= number_format($item['precio'] * $item['cantidad'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="eliminar_del_carrito.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex flex-column flex-md-row justify-content-end align-items-center mt-3 gap-3">
                    <h4 class="me-md-4 mb-0">Total: <span class="accent">$<?= number_format($total, 0, ',', '.') ?></span></h4>
                    <a href="vaciar_carrito.php" class="btn btn-outline-danger me-md-2">Vaciar carrito</a>
                    <a href="../pdf/tutorial/tuto3.php" class="btn btn-success">Finalizar compra</a>


                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center shadow-sm border border-warning border-2 rounded">
                <i class="fa fa-info-circle me-2"></i>Tu carrito está vacío.
            </div>
        <?php endif; ?>
    </main>
</section>

<footer class="py-5" style="background-color: #1c1c1c; color: #e0e0e0;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <p class="mb-1">&copy; 2025 Barbería Estilo</p>
                <a href="#" class="text-decoration-none text-secondary me-2">Privacy Policy</a>|
                <a href="#" class="text-decoration-none text-secondary mx-2">Terms of Service</a>|
                <a href="#" class="text-decoration-none text-secondary ms-2">Website Design by YourName</a>
            </div>
            <div class="col-md-4 mb-3 text-center">
                <p class="mb-2">Follow us:</p>
                <a href="https://www.instagram.com/kevin477_/" target="_blank" class="text-white me-3">
                    <i class="fa-brands fa-instagram fa-lg accent"></i>
                </a>
                <a href="#" class="text-white me-3">
                    <i class="fa-brands fa-facebook fa-lg accent"></i>
                </a>
                <a href="#" class="text-white">
                    <i class="fa-brands fa-whatsapp fa-lg accent"></i>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <p class="mb-1"><strong>Contact:</strong></p>
                <p class="mb-1">Tel: 443-643-8903</p>
                <p class="mb-1">Email: info@barberiaestilo.com</p>
                <p class="mb-0"><strong>Hours:</strong></p>
                <p class="mb-0">Mon - Thurs: 9am - 8pm</p>
                <p class="mb-0">Fri: 9am - 8pm</p>
                <p class="mb-0">Sat: 9am - 4pm</p>
                <p class="mb-0">Sun: Closed</p>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#top" class="btn btn-outline-light btn-sm">Back to top</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const faders = document.querySelectorAll('.fade-in');
    const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };
    const appearOnScroll = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, appearOptions);
    faders.forEach(fader => appearOnScroll.observe(fader));

    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
        if(window.scrollY > window.innerHeight - 50){
   header.classList.remove('transparent');
   header.classList.add('solid');
} else {
   header.classList.remove('solid');
   header.classList.add('transparent');
}

    });
</script>
</body>
</html>