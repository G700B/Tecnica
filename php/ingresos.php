<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
 header("Location: login.php");
 exit();
}


// Ingresos por día
$sql = "SELECT DATE(fecha) AS dia, SUM(precio) AS ingresos
        FROM turnos
        WHERE estado = 'activo'
        GROUP BY DATE(fecha)
        ORDER BY dia ASC";
$result = $con->query($sql);

$dias = [];
$ingresos = [];
while ($row = $result->fetch_assoc()) {
    $dias[] = $row['dia'];
    $ingresos[] = $row['ingresos'] ?? 0;
}

// Total ingresos
$sql_total = "SELECT SUM(precio) AS total FROM turnos WHERE estado = 'activo'";
$total_ingresos = $con->query($sql_total)->fetch_assoc()['total'] ?? 0;

// Total señas (si tenés la columna "senia")
$sql_senias = "SELECT SUM(senia) AS total_senias, COUNT(*) AS cantidad_senias
               FROM turnos
               WHERE estado = 'activo' AND senia > 0";
$res_senias = $con->query($sql_senias)->fetch_assoc();
$total_senias = $res_senias['total_senias'] ?? 0;
$cantidad_senias = $res_senias['cantidad_senias'] ?? 0;

// Total de turnos confirmados
$sql_turnos = "SELECT COUNT(*) AS cantidad FROM turnos WHERE estado = 'activo'";
$total_turnos = $con->query($sql_turnos)->fetch_assoc()['cantidad'] ?? 0;

?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
 <meta charset="UTF-8" />
 <title>Panel Admin | Calendario</title>
 <meta name="viewport" content="width=device-width, initial-scale=1" />
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
 <link rel="icon" type="image/png" href="../img/T.O.png">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
 
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
   padding: 3rem 0;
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
  
  /* Estilos específicos para el panel de admin */
  #inicio {
   background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.85)), url('../img/one.jpg') center/cover no-repeat;
   color: white;
   text-align: center;
   min-height: 100vh;
   display: flex;
   align-items: center;
   justify-content: center;
   flex-direction: column;
  }
  .main-container {
   padding-top: 15rem; /* Ajuste para el nuevo header */
   width: 95%;
   max-width: 1000px;
  }
  .chart-card {
   width: 100%;
   background: rgba(100, 93, 84, 0.9);
   border-radius: 12px;
   border: 1px solid rgba(255,255,255,0.1);
   box-shadow: 0 8px 15px rgba(0,0,0,0.4);
   padding: 20px;
   margin-bottom: 2rem;
  }

  /* Estilo para el contenedor del calendario */
  .calendar-container {
   width: 95%; 
   max-width: 1400px; /* Ancho máximo del contenedor del calendario */
  }
  /* Estilo para el iframe del calendario */
  .calendar-container iframe {
   min-height: 1400px; /* Aumenta la altura del iframe */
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
    <a href="panel_admin.php" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
      BLEND
    </a>
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="menuNav">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item"><a href="superadmin.php" class="nav-link text-white">PANEL</a></li>
        <li class="nav-item"><a href="ventas.php" class="nav-link text-white">VENTAS</a></li>
        <li class="nav-item"><a href="ingresos.php" class="nav-link text-white">INGRESOS</a></li>
        <li class="nav-item"><a href="clientes.php" class="nav-link text-white">CLIENTES</a></li>
        <li class="nav-item"><a href="tienda_admin.php" class="nav-link text-white">TIENDA</a></li>
        <li class="nav-item"><a href="gestion_b.php" class="nav-link text-white">BARBEROS</a></li>
        <li class="nav-item"><a href="total.php" class="nav-link text-white">TOTAL</a></li>
      </ul>
      <ul class="navbar-nav text-center mt-2 mt-lg-0">
        <li class="nav-item mt-2 mt-lg-0">
          <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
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
<main class="main-container">
  <div class="container">
    <h2 class="text-center mb-4">📊 Panel de Ingresos</h2>

    <!-- Tarjetas -->
    <div class="row g-4 mb-4">
      <!-- Total ingresos -->
      <div class="col-md-4">
        <div class="card bg-dark border-light shadow-sm text-center">
          <div class="card-body">
            <h6 class="text-muted">Total Ingresos</h6>
            <h3 class="text-success">$<?= number_format($total_ingresos, 0, ',', '.') ?></h3>
          </div>
        </div>
      </div>

      <!-- Total señas -->
      <div class="col-md-4">
        <div class="card bg-dark border-light shadow-sm text-center">
          <div class="card-body">
            <h6 class="text-muted">Total Señales</h6>
            <h3 class="text-info">$<?= number_format($total_senias, 0, ',', '.') ?></h3>
            <small><?= $cantidad_senias ?> señas recibidas</small>
          </div>
        </div>
      </div>

      <!-- Turnos confirmados -->
      <div class="col-md-4">
        <div class="card bg-dark border-light shadow-sm text-center">
          <div class="card-body">
            <h6 class="text-muted">Turnos Confirmados</h6>
            <h3 class="text-warning"><?= $total_turnos ?></h3>
          </div>
        </div>
      </div>
    </div>

    <!-- Gráfico -->
    <div class="chart-card">
      <h4 class="text-center mb-4">💰 Ingresos por Día</h4>
      <canvas id="ingresosChart"></canvas>
    </div>
  </div>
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



<script>
  const ctx = document.getElementById('ingresosChart').getContext('2d');
  const ingresosChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($dias) ?>,
      datasets: [{
        label: 'Ingresos (ARS)',
        data: <?= json_encode($ingresos) ?>,
        fill: true,
        backgroundColor: 'rgba(0, 200, 83, 0.2)',
        borderColor: 'rgba(0, 200, 83, 1)',
        borderWidth: 3,
        tension: 0.3,
        pointBackgroundColor: '#00c853',
        pointBorderColor: '#fff',
        pointRadius: 5
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { labels: { color: '#fff' } },
        tooltip: {
          callbacks: {
            label: function(context) {
              return '$' + context.parsed.y.toLocaleString();
            }
          }
        }
      },
      scales: {
        x: { ticks: { color: '#e0e0e0' }, grid: { color: 'rgba(255,255,255,0.1)' } },
        y: { ticks: { color: '#e0e0e0' }, grid: { color: 'rgba(255,255,255,0.1)' } }
      }
    }
  });
</script>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>