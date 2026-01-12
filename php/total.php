<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}

// --- Ingresos por turnos ---
$sqlTurnos = "SELECT t.id, u.nombre AS cliente, t.fecha, t.hora, t.servicio, t.precio, b.nombre AS barbero
              FROM turnos t
              INNER JOIN usuarios u ON t.usuario_id = u.id
              LEFT JOIN barberos b ON t.barbero = b.id
              WHERE t.estado='activo'";
$resTurnos = $con->query($sqlTurnos);
$turnosData = $resTurnos->fetch_all(MYSQLI_ASSOC);
$totalTurnos = array_sum(array_column($turnosData, 'precio'));

// --- Ingresos por ventas ---
$sqlVentas = "SELECT SUM(dv.cantidad*dv.precio_unitario) AS total_ventas
              FROM detalle_venta dv
              INNER JOIN ventas v ON dv.venta_id = v.id";
$resVentas = $con->query($sqlVentas);
$totalVentas = $resVentas->fetch_assoc()['total_ventas'] ?? 0;

// --- Egresos (sueldos barberos activos) ---
$sqlEgresos = "SELECT nombre, sueldo FROM barberos WHERE estado='activo'";
$resEgresos = $con->query($sqlEgresos);
$egresosData = $resEgresos->fetch_all(MYSQLI_ASSOC);
$totalEgresos = array_sum(array_column($egresosData, 'sueldo'));

// --- Detalle de ingresos para modal ---
$sqlDetalle = "SELECT t.id, u.nombre AS cliente, t.fecha, t.hora, t.servicio, t.precio, b.nombre AS barbero
               FROM turnos t
               INNER JOIN usuarios u ON t.usuario_id = u.id
               LEFT JOIN barberos b ON t.barbero = b.id
               ORDER BY t.fecha DESC, t.hora DESC";
$resDetalle = $con->query($sqlDetalle);

// --- Turnos por barbero para Google Charts ---
$sqlTurnosBarbero = "SELECT b.nombre, COUNT(*) AS turnos
                     FROM turnos t
                     LEFT JOIN barberos b ON t.barbero = b.id
                     GROUP BY b.id";
$resTurnosBarbero = $con->query($sqlTurnosBarbero);
$turnosBarbero = [];
while ($row = $resTurnosBarbero->fetch_assoc()) {
    $turnosBarbero[] = [$row['nombre'] ?? 'Sin asignar', (int) $row['turnos']];
}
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

        .nav-link:hover {
            color: #C7A86D !important;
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

        section {
            padding: 3rem 0;
            zoom: 0.9;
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

        #inicio {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.85)), url('../img/one.jpg') center/cover no-repeat;
            color: white;
            text-align: center;
            min-height: 150vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            zoom: 0.8;
        }

        .chart-container {
            /* background-color: #dc4848ff; */
            
            width: 95%;
            max-width: 1400px;
            margin-bottom: 2rem;
        }

        .modal-content {
            background-color: rgba(28, 28, 28, 0.95);
            color: #e0e0e0;
        }

        footer {
            zoom: 0.6;
        }
        @media (max-width: 991px) {
  #menuNavSuperadmin {
    background: rgba(0,0,0,0.9);
    padding: 2rem;
    border-radius: 10px;
  }

  #menuNavSuperadmin .nav-link {
    font-size: 1.5rem;
    padding: 1rem 0;
    color: #fff !important;
  }

  #menuNavSuperadmin .nav-item {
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
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavSuperadmin">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Menú colapsable -->
    <div class="collapse navbar-collapse justify-content-end" id="menuNavSuperadmin">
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


    <section id="inicio" class="d-flex flex-column justify-content-center align-items-center text-center fade-in"><br><br><br><br><br><br><br><br><br>

        <!-- Botón modal detalle -->
        <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#modalDetalleIngresos">
            <i class="fa-solid fa-eye"></i> Ver Detalle de Ingresos
        </button>

        <!-- Gráficos -->
        <div class="chart-container"><canvas id="ingresosChart"></canvas></div>
        <div class="chart-container"><canvas id="egresosChart"></canvas></div>
        <div class="chart-container" id="apexProductos"></div>
        <div class="chart-container" id="googleTurnos"></div>
    </section>

    <!-- Modal Detalle de Ingresos -->
    <div class="modal fade" id="modalDetalleIngresos" tabindex="-1" aria-labelledby="modalDetalleIngresosLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetalleIngresosLabel">Detalle de Ingresos</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-dark table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Servicio</th>
                                <th>Barbero</th>
                                <th>Precio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($turnosData as $row): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['cliente']) ?></td>
                                    <td><?= $row['fecha'] ?></td>
                                    <td><?= $row['hora'] ?></td>
                                    <td><?= htmlspecialchars($row['servicio']) ?></td>
                                    <td><?= htmlspecialchars($row['barbero'] ?? 'Sin asignar') ?></td>
                                    <td>$<?= number_format($row['precio'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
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
      <a href="#top" class="btn btn-outline-light btn-sm">Back to top</a>
    </div>
  </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script>
        // Chart.js Ingresos
        new Chart(document.getElementById('ingresosChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Turnos', 'Ventas'],
                datasets: [{ label: 'Ingresos', data: [<?= $totalTurnos ?>, <?= $totalVentas ?>], backgroundColor: ['#c7a86d', '#8C7B5D'] }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        // Chart.js Egresos
        new Chart(document.getElementById('egresosChart').getContext('2d'), {
            type: 'bar',
            data: { labels: ['Sueldos Barberos'], datasets: [{ label: 'Egresos', data: [<?= $totalEgresos ?>], backgroundColor: ['#dc3545'] }] },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        // ApexCharts Pastel Ingresos
        new ApexCharts(document.querySelector("#apexProductos"), {
            chart: { type: 'pie', height: 350 },
            series: [<?= $totalTurnos ?>, <?= $totalVentas ?>],
            labels: ['Ingresos Turnos', 'Ingresos Ventas'],
            colors: ['#c7a86d', '#8C7B5D']
        }).render();

        // Google Charts Turnos por Barbero
        google.charts.load('current', { 'packages': ['corechart'] });
        google.charts.setOnLoadCallback(function () {
            var dataArray = [['Barbero', 'Turnos'], <?php foreach ($turnosBarbero as $tb)
                echo "['" . $tb[0] . "'," . $tb[1] . "],"; ?>];
            var data = google.visualization.arrayToDataTable(dataArray);
            new google.visualization.ColumnChart(document.getElementById('googleTurnos')).draw(data, {
                title: 'Turnos por Barbero',
                backgroundColor: '#1c1c1c',
                legend: { textStyle: { color: '#e0e0e0' } },
                titleTextStyle: { color: '#c7a86d' },
                vAxis: { textStyle: { color: '#e0e0e0' } },
                hAxis: { textStyle: { color: '#e0e0e0' } }
            });
        });

        // Scroll fade-in y header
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
            } else {
                header.classList.remove('solid'); header.classList.add('transparent');
            }
        });
    </script>
</body>

</html>