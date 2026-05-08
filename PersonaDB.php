<?php
include_once 'Conexion.php';

class PersonaDB {
    public static function insertaPersona($persona) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        try {
            $consulta = 'INSERT INTO persona (nombre_completo, curp, correo_elec, telefono, direccion) VALUES (?,?,?,?,?)';
            $stmt = $dbh->prepare($consulta);
            $stmt->execute([
                $persona['nombre_completo'],
                $persona['curp'],
                $persona['correo_elec'],
                $persona['telefono'],
                $persona['direccion']
            ]);
        } catch (PDOException $e) {
            echo "Error al insertar persona: " . $e->getMessage();
        }
    }

    public static function getUltimoId() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        return $dbh->lastInsertId();
    }
}