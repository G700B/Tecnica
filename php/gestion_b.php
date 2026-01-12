<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}

// Función para ejecutar consultas seguras
function ejecutarQuery($con, $sql, $desc = "consulta")
{
    $res = $con->query($sql);
    if (!$res)
        die("Error en $desc: " . $con->error);
    return $res;
}

// Traer barberos
$sqlBarberos = "SELECT * FROM barberos";
$resBarberos = ejecutarQuery($con, $sqlBarberos, "barberos");

// Traer opiniones
$sqlOpiniones = "SELECT o.*, b.nombre AS barbero_nombre
                 FROM opiniones o
                 INNER JOIN barberos b ON b.id = o.barbero_id
                 ORDER BY o.fecha DESC";
$resOpiniones = ejecutarQuery($con, $sqlOpiniones, "opiniones");
$opiniones = [];
while ($row = $resOpiniones->fetch_assoc())
    $opiniones[] = $row;
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Barberos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            z-index: 2000;
            transition: background-color 0.3s ease;
            zoom: 0.6;
        }
        .navbar-toggler { display: block !important; border: 2px solid rgba(255,255,255,0.85) !important; border-radius: 10px; padding: 8px 12px; background: rgba(0,0,0,0.35); }
        .navbar-toggler i.fa-bars { font-size: 2rem; color: #fff; line-height: 1; }
        .navbar { position: relative; }
        header.solid { background-color: #1c1c1c !important; }
        header .container-fluid { padding: 2.5rem 0; }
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
        .nav-link:hover { color: #C7A86D !important; }
        .btn-primary {
            background-color: #c7a86d;
            border: none;
            transition: all 0.3s;
        }
        .btn-primary:hover { background-color: #b08f56; transform: scale(1.05); }
        .main-container { padding-top: 15rem; }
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
        footer {
            zoom: 0.6;
            background-color: #1c1c1c;
            color: #e0e0e0;
            padding: 3rem 0;
            text-align: center;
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
    <a href="panel_admin.php" class="navbar-brand blend-logo text-white text-decoration-none ms-3">BLEND</a>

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
            <h2 class="mb-5">👨‍🦱 Panel Barberos</h2>

            <div class="row g-4">
                <!-- LISTADO DE BARBEROS -->
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="card-title">Listado de Barberos</h5>
                        <table id="tablaBarberos" class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Especialidad</th>
                                    <th>Estado</th>
                                    <th>Motivo</th>
                                    <th>Sueldo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($b = $resBarberos->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($b['nombre']) ?></td>
                                        <td><?= htmlspecialchars($b['especialidad']) ?></td>
                                        <td><?= $b['estado'] == 1 ? 'Activo' : 'Inactivo' ?></td>
                                        <td><?= htmlspecialchars($b['motivo_estado'] ?? '') ?></td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm sueldo-input"
                                                value="<?= $b['sueldo'] ?? 0 ?>" data-id="<?= $b['id'] ?>" step="0.01">
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning cambiar-estado"
                                                data-id="<?= $b['id'] ?>"
                                                data-estado="<?= $b['estado'] ?>">
                                                <?= $b['estado'] == 1 ? 'Dar de baja' : 'Reactivar' ?>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- OPINIONES -->
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="card-title">Opiniones de Clientes</h5>
                        <table id="tablaOpiniones" class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Barbero</th>
                                    <th>Cliente</th>
                                    <th>Comentario</th>
                                    <th>Calificación</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($opiniones as $o): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($o['barbero_nombre']) ?></td>
                                        <td><?= htmlspecialchars($o['cliente']) ?></td>
                                        <td><?= htmlspecialchars($o['comentario']) ?></td>
                                        <td><?= $o['calificacion'] ?>/5</td>
                                        <td><?= $o['fecha'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </section>

    <footer>
        <p>&copy; 2025 Barbería Estilo | Website by YourName</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#tablaBarberos').DataTable({ paging: true, searching: true });
            $('#tablaOpiniones').DataTable({ paging: true, searching: true });

            // Cambiar estado con motivo
            $('.cambiar-estado').click(function () {
                const btn = $(this);
                const row = btn.closest('tr');
                const id = btn.data('id');
                const estado_actual = parseInt(btn.data('estado'));

                if (estado_actual === 1) {
                    Swal.fire({
                        title: 'Dar de baja barbero',
                        input: 'select',
                        inputOptions: {
                            vacaciones: 'Vacaciones',
                            suspension: 'Suspensión',
                            enfermedad: 'Enfermedad',
                            otro: 'Otro'
                        },
                        inputPlaceholder: 'Seleccione motivo',
                        showCancelButton: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const motivo = result.value || 'Otro';
                            $.post('ajax_barbero_estado.php', {
                                id: id,
                                estado: 0,
                                motivo: motivo
                            }, function () {
                                row.find('td:eq(2)').text('Inactivo');
                                row.find('td:eq(3)').text(motivo);
                                btn.text('Reactivar');
                                btn.data('estado', 0);
                                Swal.fire('Barbero dado de baja', '', 'success');
                            });
                        }
                    });
                } else {
                    $.post('ajax_barbero_estado.php', {
                        id: id,
                        estado: 1,
                        motivo: ''
                    }, function () {
                        row.find('td:eq(2)').text('Activo');
                        row.find('td:eq(3)').text('');
                        btn.text('Dar de baja');
                        btn.data('estado', 1);
                        Swal.fire('Barbero reactivado', '', 'success');
                    });
                }
            });

            // Cambiar sueldo
            $('.sueldo-input').change(function () {
                const id = $(this).data('id');
                const sueldo = $(this).val();
                $.post('ajax_barbero_sueldo.php', { id: id, sueldo: sueldo }, function () {
                    Swal.fire('Sueldo actualizado', '', 'success');
                });
            });
        });
    </script>
</body>
</html>
