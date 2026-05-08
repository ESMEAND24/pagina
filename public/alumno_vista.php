<?php
// Iniciar sesión y verificar acceso
session_start();
include_once '../resources/db/UsuarioDB.php';
include_once '../resources/db/GestionEscolarDB.php';

// Seguridad: Si no hay sesión o el rol no es Alumno, mandarlo al login
if (!isset($_SESSION['usuario']) || strtolower($_SESSION['rol']) != 'alumno') {
    header("Location: login.php");
    exit();
}

// Obtener datos del alumno logueado
$datosAlumno = UsuarioDB::getDatosUsuario($_SESSION['usuario']);
$idUsuario = $_SESSION['id_usuario'];

$PageTitle = "Panel del Alumno";
include '../resources/templates/head.html';
include '../resources/templates/header.html';
?>

<main style="background: #f4f7f6; min-vh-100;">
    <div class="py-5" style="background: linear-gradient(45deg, #0fb980, #20c997); color: white;">
        <div class="container px-4">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-user-graduate fa-4x shadow-sm p-3 bg-white bg-opacity-25 rounded-circle"></i>
                </div>
                <div class="ms-4">
                    <h1 class="fw-bold">¡Hola, <?= htmlspecialchars($datosAlumno['nombre_completo']) ?>!</h1>
                    <p class="mb-0 text-white-50">Bienvenido a tu portal escolar COBAEH</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-n4">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white bg-opacity-75" style="backdrop-filter: blur(5px);">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: #0fb980;">Mi Información</h5>
                        <div class="mb-3">
                            <label class="text-secondary small fw-bold d-block">CORREO ELECTRÓNICO</label>
                            <span><?= htmlspecialchars($datosAlumno['correo_elec']) ?></span>
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small fw-bold d-block">USUARIO / MATRÍCULA</label>
                            <span><?= htmlspecialchars($_SESSION['usuario']) ?></span>
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary small fw-bold d-block">ESTADO</label>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Alumno Activo</span>
                        </div>
                        <hr class="text-light">
                        <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill w-100 mt-2">Cerrar Sesión</a>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow">
                            <div class="card-body p-4 text-center">
                                <div class="icon-box mb-3 mx-auto" style="background: #e6f7f2; width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-book-open text-success fa-lg"></i>
                                </div>
                                <h5 class="fw-bold">Mis Materias</h5>
                                <p class="text-muted small">Consulta tu carga académica actual.</p>
                                <a href="mis_materias.php" class="btn btn-success rounded-pill px-4" style="background-color: #0fb980; border: none;">Ver más</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4 text-center">
                                <div class="icon-box mb-3 mx-auto" style="background: #f0edff; width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-clock fa-lg" style="color: #7d5fff;"></i>
                                </div>
                                <h5 class="fw-bold">Horarios</h5>
                                <p class="text-muted small">Revisa tus horas de clase y grupos.</p>
                                <a href="mis_horarios.php" class="btn btn-primary rounded-pill px-4" style="background-color: #7d5fff; border: none;">Consultar</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mt-2">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: #0fb980;">Notificaciones Recientes</h5>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item border-0 px-0 d-flex align-items-center">
                                <div class="me-3 text-success"><i class="fas fa-check-circle"></i></div>
                                <div>
                                    <p class="mb-0 fw-bold">Bienvenido al nuevo sistema</p>
                                    <small class="text-muted">Hoy a las 09:00 AM</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>