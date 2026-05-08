<?php
// mis_materias.php
session_start();

// Seguridad: Verificar si el usuario está logueado y es Alumno
if (!isset($_SESSION['usuario']) || strtolower($_SESSION['rol']) != 'alumno') {
    header("Location: login.php");
    exit();
}

require_once "../resources/db/Conexion.php";
$PageTitle = "Mis Materias - COBAEH";
include '../resources/templates/head.html';
include '../resources/templates/header.html';

$usuario_id = $_SESSION['id_usuario'];
$materias = [];

try {
    $conexion = Conexion::getInstancia();
    $dbh = $conexion->getDbh();

    // Consulta para obtener las materias del grupo donde está inscrito el alumno
    $sql = "SELECT m.nombre_materia, m.descripcion, g.nombre_grupo, p.nombre_completo as maestro
            FROM inscripciones i
            JOIN grupos g ON i.fk_grupo = g.id
            JOIN carga_academica ca ON g.id = ca.fk_grupo
            JOIN materias m ON ca.fk_materia = m.id
            JOIN usuario u_m ON ca.fk_maestro = u_m.id
            JOIN persona p ON u_m.fk_persona = p.id
            WHERE i.fk_alumno = ?";
    
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$usuario_id]);
    $materias = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log("Error en mis_materias.php: " . $e->getMessage());
}
?>

<main class="main" style="background-color: #f4f7f6; min-height: 100vh;">
    <div class="container py-5">
        <div class="row mb-4" data-aos="fade-down">
            <div class="col-12 text-center">
                <span class="badge rounded-pill px-3 py-2 mb-2" style="background: #e6f7f2; color: #0fb980; font-weight: bold;">Estudiante</span>
                <h1 class="display-5 fw-bold">Mis Materias</h1>
                <p class="text-secondary">Consulta tu carga académica para el ciclo escolar actual.</p>
            </div>
        </div>

        <div class="row gy-4">
            <?php if (count($materias) > 0): ?>
                <?php foreach ($materias as $m): ?>
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius: 25px; transition: transform 0.3s ease;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0fdf9; border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-book-half fs-4" style="color: #0fb980;"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title fw-bold mb-0 text-dark"><?= htmlspecialchars($m['nombre_materia']) ?></h5>
                                        <small class="text-muted"><?= htmlspecialchars($m['nombre_grupo']) ?></small>
                                    </div>
                                </div>
                                
                                <p class="card-text text-secondary small mb-4" style="text-align: justify;">
                                    <?= htmlspecialchars($m['descripcion'] ?: 'Sin descripción disponible para esta materia.') ?>
                                </p>

                                <div class="d-flex align-items-center pt-3 border-top">
                                    <div class="maestro-avatar me-2" style="width: 30px; height: 30px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill small" style="color: #1565c0;"></i>
                                    </div>
                                    <span class="small fw-bold" style="color: #555;">Prof. <?= htmlspecialchars($m['maestro']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white shadow-sm rounded-5 d-inline-block">
                        <i class="bi bi-search display-1 text-muted mb-3"></i>
                        <h4 class="text-secondary">Aún no tienes materias asignadas.</h4>
                        <p class="text-muted">Contacta a control escolar para verificar tu inscripción.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05) !important;
    }
    .icon-box i {
        transition: transform 0.3s;
    }
    .card:hover .icon-box i {
        transform: rotate(10deg) scale(1.2);
    }
</style>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>