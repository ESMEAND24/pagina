<?php
// mis_horarios.php
session_start();

// Seguridad: Solo alumnos logueados
if (!isset($_SESSION['usuario']) || strtolower($_SESSION['rol']) != 'alumno') {
    header("Location: login.php");
    exit();
}

require_once "../resources/db/Conexion.php";
$PageTitle = "Mi Horario Escolar - COBAEH";
include '../resources/templates/head.html';
include '../resources/templates/header.html';

$usuario_id = $_SESSION['id_usuario'];
$horario = [];

try {
    $conexion = Conexion::getInstancia();
    $dbh = $conexion->getDbh();

    // Consulta para obtener el horario del grupo del alumno
    // Nota: He incluido campos de hora_inicio/fin asumiendo que podrías extender tu tabla carga_academica
    $sql = "SELECT m.nombre_materia, p.nombre_completo as maestro, g.nombre_grupo
            FROM inscripciones i
            JOIN grupos g ON i.fk_grupo = g.id
            JOIN carga_academica ca ON g.id = ca.fk_grupo
            JOIN materias m ON ca.fk_materia = m.id
            JOIN usuario u_m ON ca.fk_maestro = u_m.id
            JOIN persona p ON u_m.fk_persona = p.id
            WHERE i.fk_alumno = ?";
    
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$usuario_id]);
    $horario = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log("Error en mis_horarios.php: " . $e->getMessage());
}
?>

<main class="main" style="background-color: #f8f9fa; min-height: 100vh;">
    <div class="container py-5">
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <h2 class="fw-bold" style="color: #0fb980;">Mi Horario de Clases</h2>
                <p class="text-secondary">Consulta la distribución de tus materias para el semestre en curso.</p>
            </div>
            <div class="col-lg-4 text-lg-end align-self-center">
                <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4 shadow-sm">
                    <i class="bi bi-printer-fill me-2"></i> Imprimir Horario
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 30px;" data-aos="fade-up" data-aos-delay="100">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #e6f7f2;">
                        <tr class="text-center">
                            <th class="py-4 text-uppercase small fw-bold" style="color: #0fb980; width: 25%;">Materia</th>
                            <th class="py-4 text-uppercase small fw-bold" style="color: #0fb980; width: 25%;">Docente</th>
                            <th class="py-4 text-uppercase small fw-bold" style="color: #0fb980; width: 20%;">Grupo</th>
                            <th class="py-4 text-uppercase small fw-bold" style="color: #0fb980; width: 30%;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($horario) > 0): ?>
                            <?php foreach ($horario as $h): ?>
                                <tr class="text-center">
                                    <td class="py-4">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="p-2 rounded-3 me-3" style="background: #f0fdf9;">
                                                <i class="bi bi-journal-text" style="color: #0fb980;"></i>
                                            </div>
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($h['nombre_materia']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-secondary"><?= htmlspecialchars($h['maestro']) ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark rounded-pill px-3 border"><?= htmlspecialchars($h['nombre_grupo']) ?></span>
                                    </td>
                                    <td>
                                        <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Curso Activo</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <p class="text-muted mb-0">No se encontraron clases programadas para este grupo.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 p-4 bg-white shadow-sm" style="border-radius: 20px; border-left: 5px solid #0fb980;">
            <div class="d-flex">
                <i class="bi bi-info-circle-fill fs-4 me-3" style="color: #0fb980;"></i>
                <div>
                    <h6 class="fw-bold mb-1">Información Importante</h6>
                    <p class="text-secondary small mb-0">Si notas algún error en tus materias o grupo asignado, por favor acude a las oficinas administrativas del Plantel Tepojaco para realizar la corrección necesaria.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .table thead th { border: none; }
    .table tbody td { border-color: #f1f1f1; }
    .table tbody tr:last-child td { border: none; }
    
    @media print {
        .btn, .header, .footer, .navbar { display: none !important; }
        .card { shadow: none !important; border: 1px solid #ddd !important; }
        .main { background: white !important; }
    }
</style>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>