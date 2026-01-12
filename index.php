<?php
session_start();
include 'php/conexion.php';
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Barbería Estilo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <link rel="icon" type="image/png" href="img/T.O.png">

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
#inicio {
    background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.85)), url('img/kevin2.jpg') center/cover no-repeat;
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
#servicios .card, #comentarios .card, #blend-style .card {
    background-color: #2a2a2a;
    border-radius: 12px;
    padding: 2rem;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
#servicios .card:hover, #comentarios .card:hover, #blend-style .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.6);
}
#nosotros, #servicios, #blend-style, #faq {
    background-color: #2a2a2a;
    color: #e0e0e0;
    border-radius: 12px;
    padding: 3rem;
}
#faq .accordion-item {
    background-color: #2a2a2a;
    border-radius: 12px;
    margin-bottom: 1rem;
}
footer {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 2rem 0;
    text-align: center;
}
.accent {
    color: #c7a86d;
}
#blend-style img {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    width: 100%;
    height: auto;
    object-fit: cover;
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
#comentarios .btn-like,
#comentarios .btn-laugh,
#comentarios .btn-wow {
    transition: transform 0.2s, box-shadow 0.2s;
}
#comentarios .btn-like:hover,
#comentarios .btn-laugh:hover,
#comentarios .btn-wow:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
#comentarios h2.accent {
    color: #c7a86d;
    font-weight: 700;
    letter-spacing: 1px;
}
#comentarios .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
#comentarios .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}
#comentarios .text-primary {
    color: #c7a86d !important;
}
#comentarios .btn-primary {
    background-color: #c7a86d;
    border-color: #c7a86d;
}
#comentarios .btn-primary:hover {
    background-color: #b08f56;
    border-color: #b08f56;
}
/* Menú móvil desplegado */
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
<body class="loading">



<header class="p-3 transparent navbar navbar-expand-lg fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="#inicio" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
      BLEND
    </a>
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="menuNav">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item"><a href="#" class="nav-link text-white">INICIO</a></li>
        <li class="nav-item"><a href="#servicios" class="nav-link text-white">SERVICIOS</a></li>
        <li class="nav-item"><a href="php/tienda.php" class="nav-link text-white">TIENDA</a></li>
        <li class="nav-item"><a href="php/nosotros.php" class="nav-link text-white">PELUQUEROS</a></li>
      </ul>
     <li class="nav-item mt-2 mt-lg-0">
  <a href="php/login.php" class="btn btn-book-now w-100">
    LOGIN <i class="fa-solid fa-chevron-down ms-2" style="font-size: 0.8em;"></i>
  </a>
</li>
    </div>
  </div>
</header>


<section id="inicio" class="d-flex flex-column justify-content-center align-items-center text-center fade-in">
 <p class="lead mb-4">En Blend Salon, somos estilistas y coloristas certificados en Invisible Bead Extensions® en Baltimore, MD.</p>
 <h1 class="fw-bold">Bienvenido a tu nuevo espacio de estilo, donde cada corte, color y detalle está pensado para resaltar lo mejor de ti.</h1>
</section>

<div style="background-color: #fff; color: #000;">
<section id="servicios" class="py-5 fade-in" style="background-color: #fff; color: #000;">
 <div class="container">
  <h2 class="text-center mb-5 accent">Nuestros Servicios</h2>
  <div class="row g-4" style="background-color: #fff4c2ff; color: #000;">
    <div class="col-md-4 fade-in">
    <div class="card text-center h-100" style="background-color: #eee0e0ff; color: #000;">
      <i class="fa-solid fa-scissors fa-3x mb-3 accent"></i>
      <h4>Corte Clásico</h4>
      <p>Estilo tradicional con técnica profesional. Ideal para cualquier ocasión.</p>
    </div>
    </div>
    <div class="col-md-4 fade-in">
    <div class="card text-center h-100" style="background-color: #eee0e0ff; color: #000;">
      <i class="fa-solid fa-pen-ruler fa-3x mb-3 accent"></i>
      <h4>Diseños & Fade</h4>
      <p>Degradados y diseños personalizados para un look único.</p>
    </div>
    </div>
    <div class="col-md-4 fade-in">
    <div class="card text-center h-100" style="background-color: #eee0e0ff; color: #000;">
      <i class="fa-solid fa-spa fa-3x mb-3 accent"></i>
      <h4>Afeitado</h4>
      <p>Toalla caliente, espuma y precisión para una experiencia de barbería completa.</p>
    </div>
    </div>
  </div>
 </div>
</section>

<section id="nosotros" class="fade-in" style="background-color: #e9e6d8ff; color: #000;">
 <div class="container">
  <h2 class="mb-4 accent">Sobre Nosotros</h2>
  <p class="lead">Somos una barbería con más de 10 años de experiencia brindando estilo, confianza y atención personalizada a nuestros clientes. Nos apasiona lo que hacemos y buscamos siempre que salgas con la mejor versión de vos mismo.</p>
 </div>
</section>

<section id="blend-style" class="py-5 fade-in" style="background-color: #ffffffff; color: #000;">
 <div class="container">
  <div class="row align-items-center mb-5">
    <div class="col-md-6 fade-in">
    <img src="./img/one.jpg" alt="Kelsey & Ashley" class="img-fluid rounded shadow" style="width: 400px;">
    </div>
    <div class="col-md-6 fade-in">
    <h3 class="mb-3">Meet Kelsey & Ashley</h3>
    <p>Owners & Lead Extension Specialists. Expertas en brindar el mejor estilo y cuidado en cada visita, combinando técnica profesional y atención personalizada.</p>
    <a href="#" class="btn btn-primary mt-2">Leer más</a>
    </div>
  </div>
  <div class="row align-items-center">
    <div class="col-md-6 order-md-2 fade-in">
    <img src="./img/2.jpg" alt="Nuestros Especialidades" class="img-fluid rounded shadow" style="width: 400px;">
    </div>
    <div class="col-md-6 order-md-1 fade-in">
    <h3 class="mb-3">Nuestros Especialidades</h3>
    <p>Invisible Bead Extensions, Blending y Living in Color. Cada servicio está pensado para realzar tu estilo con cuidado y profesionalismo.</p>
    <a href="#" class="btn btn-primary mt-2">Ver Servicios</a>
    </div>
  </div>
 </div>
</section>

<?php
$query_comentarios = "SELECT c.comentario, c.usuario_id, c.id, u.nombre, u.apellido 
                       FROM comentarios c 
                       INNER JOIN usuarios u ON c.usuario_id = u.id 
                       ORDER BY c.id DESC";
$resultado_comentarios = $con->query($query_comentarios);
?>
<section id="comentarios" class="fade-in py-5" style="background-color: #e9e6d8ff; color: #000;">
<div class="container">
 <?php if (isset($_GET['comentario_guardado'])): ?>
  <div class="alert alert-success alert-dismissible fade show text-center mb-4" role="alert">
    <i class="fa-solid fa-check-circle me-2"></i>
    ¡Tu comentario se ha guardado exitosamente!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
 <?php endif; ?>
 <h2 class="text-center mb-5 accent">Comentarios de nuestros clientes</h2>
 <?php if (isset($_SESSION['usuario_id'])): ?>
  <div class="text-center mb-4">
    <a href="php/index2.php" class="btn btn-primary">
    <i class="fa-solid fa-plus me-2"></i>Agregar Comentario
    </a>
  </div>
 <?php else: ?>
  <div class="text-center mb-4">
    <a href="php/login.php" class="btn btn-outline-primary">
    <i class="fa-solid fa-sign-in-alt me-2"></i>Inicia sesión para comentar
    </a>
  </div>
 <?php endif; ?>
 <div class="row justify-content-center" id="comentarios-container">
  <?php if ($resultado_comentarios && $resultado_comentarios->num_rows > 0): ?>
    <?php while($fila = $resultado_comentarios->fetch_assoc()): ?>
    <div class="col-md-6 mb-4 fade-in">
      <div class="card shadow-sm p-4" style="border-radius: 15px; background-color: rgba(255,255,255,0.95);">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
        <h6 class="mb-0 text-primary fw-bold"><?= htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']) ?></h6>
        <small class="text-muted">
          <i class="fa-solid fa-user me-1"></i>Cliente
        </small>
        </div>
        <div class="text-end">
        <small class="text-muted">
          <i class="fa-solid fa-calendar me-1"></i>Comentario
        </small>
        </div>
      </div>
      <p class="card-text mb-4" style="font-size: 1rem; line-height: 1.6; color: #333;"><?= htmlspecialchars($fila['comentario']) ?></p>
      <div class="d-flex gap-3">
        <button class="btn btn-sm btn-outline-danger btn-like">❤️ 0</button>
        <button class="btn btn-sm btn-outline-warning btn-laugh">😂 0</button>
        <button class="btn btn-sm btn-outline-info btn-wow">😮 0</button>
      </div>
      </div>
    </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-center fs-5">Todavía no hay comentarios. Sé el primero en dejar uno.</p>
  <?php endif; ?>
 </div>
</div>
</section>

</div>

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
    <a href="#inicio" class="btn btn-outline-light btn-sm">Back to top</a>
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
    document.querySelectorAll('#comentarios-container .card').forEach(card => {
    let likes = 0, laughs = 0, wows = 0;
    const btnLike = card.querySelector('.btn-like');
    const btnLaugh = card.querySelector('.btn-laugh');
    const btnWow = card.querySelector('.btn-wow');
    btnLike.addEventListener('click', () => {
      likes++;
      btnLike.textContent = `❤️ ${likes}`;
    });
    btnLaugh.addEventListener('click', () => {
      laughs++;
      btnLaugh.textContent = `😂 ${laughs}`;
    });
    btnWow.addEventListener('click', () => {
      wows++;
      btnWow.textContent = `😮 ${wows}`;
    });
    });
    const header = document.querySelector('header');
    const inicio = document.querySelector('#inicio');
    window.addEventListener('scroll', () => {
    const inicioHeight = inicio.offsetHeight;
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