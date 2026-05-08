<?php
// login.php
include '../resources/db/UsuarioDB.php';

// Iniciar sesión al principio
session_start();

$usuario = '';
$error_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $passwordIngresado = $_POST['contrasenia'] ?? '';

    // 1. Obtener el hash de la base de datos
    $passwordHasheado = UsuarioDB::getPasswordHashByUser($usuario);

    // 2. Validación
    if ($passwordHasheado && password_verify($passwordIngresado, $passwordHasheado) && UsuarioDB::esActivo($usuario)) {
        
        // 3. Obtener datos detallados (Método corregido con 'l')
        $consulta = UsuarioDB::getUsuarioTipoClientePorUsuario($usuario);
        $tipoUsuario = $consulta['tipo_usuario']; 
        
        // CONFIGURACIÓN DE SESIÓN
        $_SESSION['usuario'] = $usuario;
        $_SESSION['id_usuario'] = $consulta['id'];
        $_SESSION['rol'] = $tipoUsuario; 

        // 4. Redirección según rol
        $rolL = strtolower($tipoUsuario);

        if ($rolL == 'administrador') {
            header("Location: administrador_vista.php");
        } elseif ($rolL == 'maestro') {
            header("Location: maestro_vista.php");
        } else {
            header("Location: alumno_vista.php");
        }
        exit();
    } else {
        $error_mensaje = "Usuario o contraseña incorrectos, o cuenta inactiva.";
    }
}

$PageTitle = "Acceso Escolar - COBAEH";
include '../resources/templates/head.html';
include '../resources/templates/header.html';
?>

<main>
    <div class="container-fluid min-vh-100 d-flex align-items-center" style="background: linear-gradient(135deg, #12d392 0%, #0fb980 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-11 col-sm-9 col-md-5 shadow-lg p-5 bg-white rounded-5 bg-opacity-75" style="backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.5);">
                    
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock-fill display-4" style="color: #0fb980;"></i>
                        <h2 class="fw-bold mt-2" style="color: #0fb980;">Sistema Escolar</h2>
                        <p class="text-secondary small">COBAEH Plantel Tepojaco</p>
                    </div>

                    <?php if ($error_mensaje): ?>
                        <div class="alert alert-danger rounded-pill small text-center p-2 mb-4">
                            <?= $error_mensaje ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold text-uppercase" for="usuario">Usuario / Matrícula</label>
                            <input class="form-control rounded-pill border-0 shadow-sm p-3" type="text" name="usuario" id="usuario" 
                                   value="<?= htmlspecialchars($usuario) ?>" required placeholder="Ej. 2024EST001">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold text-uppercase" for="contrasenia">Contraseña</label>
                            <input class="form-control rounded-pill border-0 shadow-sm p-3" type="password" name="contrasenia" id="contrasenia" required placeholder="••••••••">
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm fw-bold" 
                                    style="background: linear-gradient(45deg, #0fb980, #20c997); border: none; padding: 15px;">
                                ENTRAR AL PORTAL
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="Registro_usuario.php" class="small text-decoration-none fw-bold" style="color: #0fb980;">
                                ¿No tienes cuenta? Regístrate aquí
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(15, 185, 128, 0.2);
    }
    body {
        overflow-x: hidden;
    }
</style>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>