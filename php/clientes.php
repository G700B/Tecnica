<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}

// Datos de clientes por mes
$sqlMeses = "SELECT DATE_FORMAT(creado_en, '%Y-%m') AS mes, COUNT(*) AS cantidad
             FROM usuarios WHERE rol='usuario'
             GROUP BY mes ORDER BY mes ASC";
$resMeses = $con->query($sqlMeses);
$meses = [];
$cantidades = [];
while ($row = $resMeses->fetch_assoc()) {
    $meses[] = $row['mes'];
    $cantidades[] = $row['cantidad'];
}

// Nuevos vs recurrentes
$nuevos = $con->query("SELECT COUNT(*) AS n FROM usuarios WHERE rol='usuario' AND DATE(creado_en) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetch_assoc()['n'];
$recurrentes = $con->query("SELECT COUNT(*) AS r FROM usuarios WHERE rol='usuario'")->fetch_assoc()['r'] - $nuevos;

// Top 5 clientes
$resTop = $con->query("SELECT u.nombre, COUNT(t.id) AS cantidad_turnos
                       FROM turnos t INNER JOIN usuarios u ON u.id=t.usuario_id
                       GROUP BY u.id, u.nombre ORDER BY cantidad_turnos DESC LIMIT 5");
$topClientes = [];
while ($row = $resTop->fetch_assoc()) {
    $topClientes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #1c1c1c;
            color: #e0e0e0;
            scroll-behavior: smooth;
            
        }

        header {
            background: transparent !important;
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: background-color 0.3s ease;
            zoom: 0.6;
        }

        header.transparent {
            background-color: transparent !important;
        }

        header.solid {
            background-color: #1c1c1c !important;
        }

        header .container-fluid {
            padding: 2.5rem 0;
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
            transition: color 0.3s;
            padding: 2rem 3rem !important;
        }

        .nav-link:hover {
            color: #C7A86D !important;
        }

        .btn-primary {
            background-color: #c7a86d;
            border: none;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #b08f56;
            transform: scale(1.05);
        }

        .main-container {
            padding-top: 15rem;
        }

        .card {
            background-color: rgba(80, 71, 56, 0.9);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.4);
        }

        #inicio {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.85)), url('../img/one.jpg') center/cover no-repeat;
            color: white;
            text-align: center;
            min-height: 200vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
             zoom: 0.8;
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

        footer {
            zoom: 0.6;
            background-color: #1c1c1c;
            color: #e0e0e0;
            padding: 3rem 0;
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

    <!-- Botón colapsable para móvil -->
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Menú colapsable -->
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
    </div>
  </div>
</header>


    <section id="inicio" class="fade-in w-100">
        <main class="main-container container text-center">
            <h2 class="mb-5">📊 Panel de Clientes</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card p-3 mb-4">
                        <h5 class="card-title">Clientes nuevos por mes</h5>
                        <canvas id="clientesMes"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3 mb-4">
                        <h5 class="card-title">Nuevos vs Recurrentes (últimos 30 días)</h5>
                        <canvas id="nuevosVsRecurrentes"></canvas>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card p-3">
                        <h5 class="card-title">Top 5 Clientes más activos</h5>
                        <table id="tablaClientes" class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Cantidad de turnos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topClientes as $c): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                                        <td><?= $c['cantidad_turnos'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </section>

    <footer class="text-center">
        <p>&copy; 2025 Barbería Estilo | Website by YourName</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const faders = document.querySelectorAll('.fade-in');
        const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };
        const appearOnScroll = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, appearOptions);
        faders.forEach(fader => appearOnScroll.observe(fader));

        const header = document.querySelector('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > window.innerHeight - 50) {
                header.classList.remove('transparent'); header.classList.add('solid');
            } else { header.classList.remove('solid'); header.classList.add('transparent'); }
        });

        // Chart.js
        new Chart(document.getElementById('clientesMes'), {
            type: 'bar',
            data: { labels: <?= json_encode($meses) ?>, datasets: [{ label: 'Clientes Nuevos', data: <?= json_encode($cantidades) ?>, backgroundColor: 'rgba(54,162,235,0.7)' }] },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        new Chart(document.getElementById('nuevosVsRecurrentes'), {
            type: 'pie',
            data: { labels: ['Nuevos', 'Recurrentes'], datasets: [{ data: [<?= $nuevos ?>, <?= $recurrentes ?>], backgroundColor: ['#28a745', '#ffc107'] }] }
        });

        // DataTables
        $(document).ready(function () { $('#tablaClientes').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" } }); });
    </script>
</body>

</html>