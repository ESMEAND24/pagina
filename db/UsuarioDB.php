<?php
include_once 'Conexion.php';

class UsuarioDB {

    // 1. Obtener el hash para verificar la contraseña
    public static function getPasswordHashByUser($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT password FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$usuario]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return ($resultado) ? $resultado['password'] : false;
        } catch (PDOException $e) {
            error_log("Error en getPasswordHashByUser: " . $e->getMessage());
            return false;
        }
    }

    // 2. ESTE ES EL MÉTODO QUE TU LOGIN.PHP ESTÁ PIDIENDO (Línea 22-23)
    // Se llama exactamente getUsuarioTipoClientePorUsuario para que no de error
    public static function getUsuarioTipoClientePorUsuario($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            // Buscamos el tipo_usuario y el id para la sesión
            $consulta = 'SELECT id, tipo_usuario FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$usuario]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ? $resultado : null;
        } catch (PDOException $e) {
            error_log("Error en getUsuarioTipoClientePorUsuario: " . $e->getMessage());
            return null;
        }
    }

    // 3. Verificar si la cuenta está activa
    public static function esActivo($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT activo FROM usuario WHERE usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$usuario]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($resultado && $resultado['activo'] == 1);
        } catch (PDOException $e) {
            return false;
        }
    }

    // 4. Método adicional para datos del perfil
    public static function getDatosUsuario($usuario) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'SELECT u.id, u.usuario, u.tipo_usuario, p.nombre_completo, p.correo_elec 
                         FROM usuario u 
                         JOIN persona p ON u.fk_persona = p.id 
                         WHERE u.usuario = ?';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([$usuario]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
}