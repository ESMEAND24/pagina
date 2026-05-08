<?php
// 1. ACTIVAR DIAGNÓSTICO (Para que no se quede en blanco)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. SEGURIDAD: Solo Administrador
if (!isset($_SESSION['usuario']) || strtolower($_SESSION['rol']) != 'administrador') {
    header("Location: login.php"); exit();
}

// 3. CONEXIÓN CON VALIDACIÓN DE RUTA
$ruta_db = "../resources/db/Conexion.php";
if (!file_exists($ruta_db)) {
    die("Error: No se encuentra Conexion.php en " . realpath("../") . "/resources/db/");
}
require_once $ruta_db;

$mensaje = "";

try {
    $conexion = Conexion::getInstancia();
    $dbh = $conexion->getDbh();

    // 4. LÓGICA: AGREGAR MATERIA
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_materia'])) {
        $nombre = trim($_POST['nombre_materia']);
        $desc = trim($_POST['descripcion']);

        if (!empty($nombre)) {
            $stmt = $dbh->prepare("INSERT INTO materias (nombre_materia, descripcion) VALUES (?, ?)");
            $stmt->execute([$nombre, $desc]);
            $mensaje = "<div class='alert alert-success rounded-pill px-4'>✨ Materia registrada con éxito</div>";
        }
    }

    // 5. LÓGICA: ELIMINAR MATERIA
    if (isset($_GET['eliminar'])) {
        $stmt = $dbh->prepare("DELETE FROM materias WHERE id = ?");
        $stmt->execute([$_GET['eliminar']]);
        header("Location: admin_materias.php"); exit();
    }

    // 6. CONSULTA DE MATERIAS
    $lista_materias = $dbh->query("SELECT * FROM materias ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("<div style='background:#fff5f5; color:#e53e3e; padding:30px; border-radius:15px; border:2px solid #feb2b2; margin:20px; font-family:sans-serif;'>
            <h3 style='margin-top:0'>❌ Error de Base de Datos</h3>
            <p>Verifica que la tabla <strong>materias</strong> exista.</p>
            <code>" . $e->getMessage() . "</code>
         </div>");
}

$PageTitle = "Gestión de Materias - COBAEH";
@include '../resources/templates/head.html';
@include '../resources/templates/header.html';
?>

<main class="container py-5">
    <div class="text-center mb-5" data-aos="fade-down">
        <h2 class="fw-bold" style="color: #0fb980;">Catálogo de Materias</h2>
        <p class="text-secondary">Define las materias para el Plantel Tepojaco</p>
        <div class="mx-auto" style="width: 60px; height: 4px; background: #0fb980; border-radius: 10px;"></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 25px; background: white;">
                <h5 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2"></i>Nueva Materia</h5>
                <?php echo $mensaje; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nombre</label>
                        <input type="text" name="nombre_materia" class="form-control rounded-pill border-0 bg-light p-3" placeholder="Ej. Programación PHP" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Descripción</label>
                        <textarea name="descripcion" class="form-control rounded-4 border-0 bg-light p-3" rows="3" placeholder="Detalles de la materia..."></textarea>
                    </div>
                    <button type="submit" name="agregar_materia" class="btn btn-success rounded-pill w-100 p-3 fw-bold shadow-sm" style="background: #0fb980; border:none;">
                        GUARDAR MATERIA
                    </button>
                </form>
            </div>
            
            <div class="mt-4 text-center">
                <a href="administrador_vista.php" class="btn btn-link text-decoration-none text-secondary small">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Panel Principal
                </a>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 25px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="text-secondary small fw-bold">
                            <tr>
                                <th>MATERIA</th>
                                <th>DESCRIPCIÓN</th>
                                <th class="text-center">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista_materias as $m): ?>
                            <tr>
                                <td><span class="fw-bold text-dark"><?= htmlspecialchars($m['nombre_materia']) ?></span></td>
                                <td class="small text-muted"><?= htmlspecialchars($m['descripcion']) ?></td>
                                <td class="text-center">
                                    <a href="?eliminar=<?= $m['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('¿Eliminar materia?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($lista_materias)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No hay materias registradas aún.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php 
@include '../resources/templates/footer.html'; 
@include '../resources/templates/scripts.html';
?>