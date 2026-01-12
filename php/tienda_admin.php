<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}

// Función para verificar consultas
function ejecutarQuery($con, $sql, $desc = "consulta")
{
    $res = $con->query($sql);
    if (!$res) {
        die("Error en $desc: " . $con->error);
    }
    return $res;
}

// Ventas con cliente y total
$sqlVentas = "SELECT v.id, v.fecha, v.total, u.nombre AS cliente
              FROM ventas v
              INNER JOIN usuarios u ON u.id = v.usuario_id
              ORDER BY v.fecha ASC";
$resVentas = ejecutarQuery($con, $sqlVentas, "ventas");
$ventas = [];
while ($row = $resVentas->fetch_assoc()) {
    $ventas[] = $row;
}

// Detalle de ventas para productos más vendidos (tabla correcta: productos)
$sqlDetalle = "SELECT p.nombre, SUM(d.cantidad) AS total_vendido
               FROM detalle_venta d
               INNER JOIN productos p ON p.id = d.producto_id
               GROUP BY p.id ORDER BY total_vendido DESC";
$resDetalle = ejecutarQuery($con, $sqlDetalle, "detalle de ventas");
$productos = [];
while ($row = $resDetalle->fetch_assoc()) {
    $productos[] = $row;
}

// Datos para gráfico de ingresos por día
$sqlIngresos = "SELECT DATE(fecha) AS dia, SUM(total) AS total
                FROM ventas
                GROUP BY dia ORDER BY dia ASC";
$resIngresos = ejecutarQuery($con, $sqlIngresos, "ingresos por día");
$dias = [];
$totales = [];
while ($row = $resIngresos->fetch_assoc()) {
    $dias[] = $row['dia'];
    $totales[] = $row['total'];
}

// Totales generales
$resTotal = ejecutarQuery($con, "SELECT SUM(total) AS total FROM ventas", "total general");
$totalGeneral = $resTotal->fetch_assoc()['total'];

$resCount = ejecutarQuery($con, "SELECT COUNT(*) AS c FROM ventas", "cantidad de ventas");
$cantidadVentas = $resCount->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Ventas</title>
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
            background-color: rgba(42, 42, 42, 0.9);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.4);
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


    <section id="inicio" class="fade-in w-100">
        <main class="main-container container text-center">
            <h2 class="mb-5">💰 Panel de Ventas / Ingresos</h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card p-3 mb-4">
                        <h5 class="card-title">Ingresos por día</h5>
                        <canvas id="ingresosDia"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3 mb-4">
                        <h5 class="card-title">Totales generales</h5>
                        <p>Total Ventas: <?= $cantidadVentas ?></p>
                        <p>Ingreso Total: $<?= number_format($totalGeneral, 2, ",", ".") ?></p>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="card-title">Top Productos más vendidos</h5>
                        <table id="tablaProductos" class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Unidades vendidas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                                        <td><?= $p['total_vendido'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="card-title">Detalle de ventas</h5>
                        <table id="tablaVentas" class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ventas as $v): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($v['cliente']) ?></td>
                                        <td><?= $v['fecha'] ?></td>
                                        <td>$<?= number_format($v['total'], 2, ",", ".") ?></td>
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
            entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); } });
        }, appearOptions);
        faders.forEach(fader => appearOnScroll.observe(fader));

        const header = document.querySelector('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > window.innerHeight - 50) { header.classList.remove('transparent'); header.classList.add('solid'); }
            else { header.classList.remove('solid'); header.classList.add('transparent'); }
        });

        // Gráfico ingresos por día
        const ctx = document.getElementById('ingresosDia').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($dias) ?>,
                datasets: [{
                    label: 'Ingresos $',
                    data: <?= json_encode($totales) ?>,
                    backgroundColor: 'rgba(199,168,109,0.7)',
                    borderColor: 'rgba(199,168,109,1)',
                    borderWidth: 1
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // Inicializar DataTables
        $(document).ready(function () {
            $('#tablaVentas').DataTable({ paging: true, searching: true });
            $('#tablaProductos').DataTable({ paging: true, searching: true });
        });
    </script>
</body>

</html>