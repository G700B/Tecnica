<?php
session_start();
include("conexion.php");

// Esta página solo es accesible para usuarios con el rol 'admin'
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8" />
    <title>Panel Admin | Usuarios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="../img/T.O.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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
            padding: 3rem 0;
            zoom: 0.9;
        }
      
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
        .main-container {
            padding-top: 15rem;
        }
        .card-user {
            background-color: #2a2a2a;
            border-radius: 12px;
            padding: 2rem;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            height: 100%;
        }
        .card-user:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.4);
        }
        .card-user h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #c7a86d;
        }
        .card-user p {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        .badge-total {
            background-color: #555;
        }
        .badge-confirmado {
            background-color: #28a745;
        }
        .badge-cancelado {
            background-color: #dc3545;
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
            }
        }
    </style>
</head>
<body>

<header class="p-3 transparent navbar navbar-expand-lg fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a href="panel_admin.php" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
            BLEND
        </a>
        <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="menuNav">
            <ul class="navbar-nav mx-auto text-center">
                <li class="nav-item"><a href="panel_admin.php" class="nav-link text-white">PANEL</a></li>
                <li class="nav-item"><a href="agregar_admin.php" class="nav-link text-white">AGREGAR ADMIN</a></li>
                <li class="nav-item"><a href="historial_admin.php" class="nav-link text-white">HISTORIAL</a></li>
                <li class="nav-item"><a href="servicio_admin.php" class="nav-link text-white">SERVICIOS</a></li>
                <li class="nav-item"><a href="perfil.php" class="nav-link accent">USUARIOS</a></li>
            </ul>
            <ul class="navbar-nav text-center mt-2 mt-lg-0">
                <li class="nav-item mt-2 mt-lg-0">
                    <div class="dropdown">
                        <button class="btn btn-primary w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="cerrar_sesion.php">Cerrar sesión</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>

<section id="inicio" class="d-flex flex-column justify-content-center align-items-center text-center fade-in">
    <div class="container main-container">
        <h2 class="text-center fw-bold my-5 accent">
            <i class="fa-solid fa-users me-3"></i>Usuarios Registrados
        </h2>

        <div class="row g-4 justify-content-center">
            <?php
            // Consulta para obtener todos los usuarios, ya que el 'perfil' no debería estar restringido
            $sql_usuarios = "SELECT id, nombre, email, rol FROM usuarios";
            $res_usuarios = $con->query($sql_usuarios);
            ?>

            <?php if ($res_usuarios->num_rows > 0): ?>
                <?php while ($usuario = $res_usuarios->fetch_assoc()): ?>
                    <?php
                    // Contar turnos totales
                    $sql_total_turnos = "SELECT COUNT(*) AS total FROM turnos WHERE usuario_id = " . $usuario['id'];
                    $res_total = $con->query($sql_total_turnos)->fetch_assoc();
                    $total_turnos = $res_total['total'];

                    // Contar turnos confirmados
                    $sql_confirmados = "SELECT COUNT(*) AS confirmados FROM turnos WHERE usuario_id = " . $usuario['id'] . " AND estado = 'confirmado'";
                    $res_confirmados = $con->query($sql_confirmados)->fetch_assoc();
                    $turnos_confirmados = $res_confirmados['confirmados'];
                    
                    // Contar turnos cancelados
                    $sql_cancelados = "SELECT COUNT(*) AS cancelados FROM turnos WHERE usuario_id = " . $usuario['id'] . " AND estado = 'cancelado'";
                    $res_cancelados = $con->query($sql_cancelados)->fetch_assoc();
                    $turnos_cancelados = $res_cancelados['cancelados'];
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card card-user shadow-lg">
                            <div class="card-body">
                                <h5 class="mb-3">
                                    <i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($usuario['nombre']) ?>
                                </h5>
                                <p><strong>ID:</strong> <?= htmlspecialchars($usuario['id']) ?></p>
                                <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
                                <p><strong>Rol:</strong> <?= htmlspecialchars($usuario['rol']) ?></p>
                                
                                <hr class="my-3 border-secondary">
                                <p class="mb-2"><strong>Estadísticas de turnos:</strong></p>
                                <p>
                                    <span class="badge badge-total me-2">Total: <?= $total_turnos ?></span>
                                    <span class="badge badge-confirmado me-2">Confirmados: <?= $turnos_confirmados ?></span>
                                    <span class="badge badge-cancelado">Cancelados: <?= $turnos_cancelados ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm">
                        <i class="fa-solid fa-info-circle me-2"></i>No hay usuarios registrados.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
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