<?php
include_once 'Conexion.php';

class MateriaDB {
    public static function getMaterias() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        $stmt = $dbh->query("SELECT * FROM materias");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function insertarMateria($nombre, $desc) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        $stmt = $dbh->prepare("INSERT INTO materias (nombre_materia, descripcion) VALUES (?,?)");
        return $stmt->execute([$nombre, $desc]);
    }
}