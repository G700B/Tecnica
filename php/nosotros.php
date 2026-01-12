<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peluqueros Certificados en Extensiones Invisible Bead® | Barbería Estilo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="../img/T.O.png">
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
      padding: 2rem 3rem !important;
    }

    .btn-book-now {
      background-color: #A38C6C;
      color: #fff;
      border: none;
      font-weight: 600;
      padding: 25px 50px;
      font-size: 1.4rem;
    }

    .nav-link:hover {
      color: #C7A86D !important;
    }

    .btn-book-now:hover {
      background-color: #8C7B5D;
      transform: scale(1.05);
    }

    section {
      padding: 6rem 0;
    }

    #inicio {
      background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.85)), url('../img/barberos.avif') center/cover no-repeat;
      color: white;
      text-align: center;
      min-height: 200vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
    }

    .stylist-img-container {
      width: 70%;
      height: 600px;
      border-radius: 50% 50% 0 0;
      overflow: hidden;
      margin-bottom: 1rem;
    }

    .stylist-img-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .stylist-info {
      text-align: center;
    }

    .stylist-info h3 {
      font-size: 1.5rem;
      font-weight: bold;
      margin-top: 1rem;
    }

    footer {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 2rem 0;
      text-align: center;
    }

    .accent {
      color: #c7a86d;
    }

    /* Galería */
    .modal img {
      max-height: 70vh;
      object-fit: cover;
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
      <a href="#inicio" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
        BLEND
      </a>
      <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="menuNav">
        <ul class="navbar-nav mx-auto text-center">
          <li class="nav-item"><a href="../index.php" class="nav-link text-white">INICIO</a></li>
          <li class="nav-item"><a href="tienda.php" class="nav-link text-white">TIENDA</a></li>
          <li class="nav-item"><a href="#stylists" class="nav-link text-white">PELUQUEROS</a></li>
        </ul>
        <ul class="navbar-nav text-center mt-2 mt-lg-0">
          <li class="nav-item mt-2 mt-lg-0">
            <a href="login.php" class="btn btn-book-now w-100">
              LOGIN <i class="fa-solid fa-chevron-down ms-2" style="font-size: 0.8em;"></i>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </header>

  <section id="inicio">
    <p class="lead mb-4">En Blend Salon, somos estilistas y coloristas certificados en Invisible Bead Extensions® en Baltimore, MD.</p>
    <h1 class="fw-bold">Bienvenido a tu nuevo espacio de estilo, donde cada corte, color y detalle está pensado para resaltar lo mejor de ti.</h1>
  </section>

<section id="stylists" class="py-5 fade-in" style="background-color: #fff; color: #000;">
  <div class="container">
    <h2 class="text-center mb-5 accent">Conocé a nuestros peluqueros</h2>
    <div class="row g-4 justify-content-center">
      
      <!-- Kevin -->
      <div class="col-md-6 mb-4 d-flex flex-column align-items-center">
        <div class="stylist-img-container">
          <img src="../img/KE.PNG" alt="Kevin" class="img-fluid">
        </div>
        <div class="stylist-info">
          <h3>KEVIN</h3>
          <p>Especialista en color y rubios, técnico maestro en Invisible Bead Extensions®</p>
          <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#galeriaKevin">Ver cortes de Kevin</button>
        </div>
      </div>

      <!-- Federico -->
      <div class="col-md-6 mb-4 d-flex flex-column align-items-center">
        <div class="stylist-img-container">
          <img src="../img/FE.PNG" alt="Federico" class="img-fluid">
        </div>
        <div class="stylist-info">
          <h3>FEDERICO</h3>
          <p>Colorista y especialista en rubios, artista élite de Invisible Bead Extensions®</p>
          <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#galeriaFederico">Ver cortes de Federico</button>
        </div>
      </div>

      <!-- Alejo -->
      <div class="col-md-6 mb-4 d-flex flex-column align-items-center">
        <div class="stylist-img-container">
          <img src="../img/AL.JPG" alt="Alejo" class="img-fluid">
        </div>
        <div class="stylist-info">
          <h3>ALEJO</h3>
          <p>Especialista en color, recién certificado en Invisible Bead Extensions®, Estilista Nivel 1</p>
          <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#galeriaAlejo">Ver cortes de Alejo</button>
        </div>
      </div>

      <!-- Figueroa -->
      <div class="col-md-6 mb-4 d-flex flex-column align-items-center">
        <div class="stylist-img-container">
          <img src="../img/FI.PNG" alt="Figueroa" class="img-fluid">
        </div>
        <div class="stylist-info">
          <h3>FIGUEROA</h3>
          <p>Especialista en color y rubios, estilista certificado en Invisible Bead Extensions®, Nivel 1</p>
          <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#galeriaFigueroa">Ver cortes de Figueroa</button>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Galerías para todos los barberos -->
<!-- Modal Kevin -->
<div class="modal fade" id="galeriaKevin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header border-0">
        <h5 class="modal-title">Cortes de Kevin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="carouselKevin" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="../img/corte1.png" class="d-block w-100" alt="Corte 1"></div>
            <div class="carousel-item"><img src="../img/corte2.jpg" class="d-block w-100" alt="Corte 2"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselKevin" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselKevin" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Federico -->
<div class="modal fade" id="galeriaFederico" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header border-0">
        <h5 class="modal-title">Cortes de Federico</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="carouselFederico" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="../img/corte1.png" class="d-block w-100" alt="Corte 1"></div>
            <div class="carousel-item"><img src="../img/corte2.jpg" class="d-block w-100" alt="Corte 2"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselFederico" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselFederico" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Alejo -->
<div class="modal fade" id="galeriaAlejo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header border-0">
        <h5 class="modal-title">Cortes de Alejo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="carouselAlejo" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="../img/corte1.png" class="d-block w-100" alt="Corte 1"></div>
            <div class="carousel-item"><img src="../img/corte2.jpg" class="d-block w-100" alt="Corte 2"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselAlejo" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselAlejo" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Figueroa -->
<div class="modal fade" id="galeriaFigueroa" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header border-0">
        <h5 class="modal-title">Cortes de Figueroa</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="carouselFigueroa" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="../img/corte1.png" class="d-block w-100" alt="Corte 1"></div>
            <div class="carousel-item"><img src="../img/corte2.jpg" class="d-block w-100" alt="Corte 2"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselFigueroa" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselFigueroa" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
      </div>
    </div>
  </div>
</div>


  <footer class="py-5" style="background-color: #1c1c1c; color: #e0e0e0;">
    <div class="container text-center">
      <p>&copy; 2025 Barbería Estilo</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
