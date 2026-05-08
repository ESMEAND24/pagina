<?php
$PageTitle = "Registro de Usuario - COBAEH";
include '../resources/templates/head.html';
include '../resources/templates/header.html';

// Importar las clases de base de datos que ya usas
require_once "../resources/db/Conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $curp = $_POST['curp'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $user = $_POST['usuario'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo_usuario'];

    try {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        $dbh->beginTransaction();

        // 1. Insertar en tabla Persona
        $sqlPersona = "INSERT INTO persona (nombre_completo, curp, correo_elec, telefono) VALUES (?, ?, ?, ?)";
        $stmtP = $dbh->prepare($sqlPersona);
        $stmtP->execute([$nombre, $curp, $correo, $telefono]);
        $idPersona = $dbh->lastInsertId();

        // 2. Insertar en tabla Usuario
        $sqlUsuario = "INSERT INTO usuario (usuario, password, fk_persona, tipo_usuario, activo) VALUES (?, ?, ?, ?, 1)";
        $stmtU = $dbh->prepare($sqlUsuario);
        $stmtU->execute([$user, $pass, $idPersona, $tipo]);

        $dbh->commit();
        $mensaje = "<div class='alert alert-success rounded-pill'>¡Registro exitoso! Ya puedes iniciar sesión.</div>";
    } catch (Exception $e) {
        if (isset($dbh)) $dbh->rollBack();
        $mensaje = "<div class='alert alert-danger rounded-pill'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<main class="main" style="background-color: #f8f9fa; min-height: 80vh; display: flex; align-items: center;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg" style="border-radius: 30px;">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-circle fs-1" style="color: #0fb980;"></i>
                            <h2 class="fw-bold mt-2">Crear Cuenta</h2>
                            <p class="text-secondary">Sistema de Gestión - Plantel Tepojaco</p>
                        </div>

                        <?php echo $mensaje; ?>

                        <form action="Registro_usuario.php" method="POST" class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control rounded-pill bg-light border-0 p-3" placeholder="Ej. Esmeralda Andrade" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">CURP</label>
                                <input type="text" name="curp" class="form-control rounded-pill bg-light border-0 p-3" maxlength="18" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tipo de Usuario</label>
                                <select name="tipo_usuario" class="form-select rounded-pill bg-light border-0 p-3" required>
                                    <option value="Alumno">Alumno</option>
                                    <option value="Maestro">Maestro</option>
                                    <option value="Administrador">Administrador</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Correo Electrónico</label>
                                <input type="email" name="correo" class="form-control rounded-pill bg-light border-0 p-3" placeholder="ejemplo@correo.com">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Teléfono</label>
                                <input type="text" name="telefono" class="form-control rounded-pill bg-light border-0 p-3">
                            </div>

                            <hr class="my-4 opacity-25">

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nombre de Usuario</label>
                                <input type="text" name="usuario" class="form-control rounded-pill bg-light border-0 p-3" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Contraseña</label>
                                <input type="password" name="password" class="form-control rounded-pill bg-light border-0 p-3" required>
                            </div>

                            <div class="col-12 text-center mt-5">
                                <button type="submit" class="btn btn-success rounded-pill px-5 py-3 fw-bold shadow-sm" style="background-color: #0fb980; border: none; width: 100%;">
                                    REGISTRAR AHORA
                                </button>
                                <p class="mt-3 small text-secondary">¿Ya tienes cuenta? <a href="login.php" style="color: #0fb980;">Inicia sesión aquí</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(15, 185, 128, 0.1);
        background-color: #fff !important;
        border: 1px solid #0fb980 !important;
    }
    .card {
        transition: transform 0.3s ease;
    }
</style>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>