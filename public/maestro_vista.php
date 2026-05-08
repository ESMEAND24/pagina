<?php
session_start();
if (!isset($_SESSION['usuario']) || strtolower($_SESSION['rol']) != 'maestro') {
    header("Location: login.php"); exit();
}

require_once "../resources/db/Conexion.php";
$PageTitle = "Panel Docente - COBAEH";
include '../resources/templates/head.html';
include '../resources/templates/header.html';

$maestro_id = $_SESSION['id_usuario'];
$dbh = Conexion::getInstancia()->getDbh();

// Obtener alumnos de los grupos asignados al maestro
$sqlAlumnos = "SELECT u.id as id_alumno, p.nombre_completo, g.nombre_grupo, m.nombre_materia 
               FROM carga_academica ca
               JOIN grupos g ON ca.fk_grupo = g.id
               JOIN materias m ON ca.fk_materia = m.id
               JOIN inscripciones i ON g.id = i.fk_grupo
               JOIN usuario u ON i.fk_alumno = u.id
               JOIN persona p ON u.fk_persona = p.id
               WHERE ca.fk_maestro = ?";

$stmt = $dbh->prepare($sqlAlumnos);
$stmt->execute([$maestro_id]);
$alumnos = $stmt->fetchAll();
?>

<main class="container py-5">
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h2 class="fw-bold" style="color: #12d392;">Panel de Calificaciones</h2>
            <p class="text-secondary">Gestiona el progreso académico de tus alumnos.</p>
        </div>
    </div>

    <div class="row gy-4">
        <?php foreach($alumnos as $a): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 20px; border-top: 5px solid #12d392;">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-fill text-success"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0"><?= $a['nombre_completo'] ?></h6>
                        <small class="text-muted"><?= $a['nombre_grupo'] ?></small>
                    </div>
                </div>
                <p class="small mb-1"><strong>Materia:</strong> <?= $a['nombre_materia'] ?></p>
                
                <div class="input-group mt-3">
                    <input type="number" step="0.1" class="form-control rounded-start-pill border-light bg-light" placeholder="Calificación">
                    <button class="btn btn-success rounded-end-pill px-3" style="background: #12d392; border:none;">Guardar</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include '../resources/templates/footer.html'; ?>