<?php
include_once 'Conexion.php';

class GestionEscolarDB {
    // Para inscribir un alumno a un grupo
    public static function inscribirAlumno($idAlumno, $idGrupo) {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        $stmt = $dbh->prepare("INSERT INTO inscripciones (fk_alumno, fk_grupo, fecha_inscripcion) VALUES (?,?,?)");
        return $stmt->execute([$idAlumno, $idGrupo, date('Y-m-d')]);
    }

    // Para ver la carga académica (Maestro -> Materia -> Grupo)
    public static function getCargaAcademica() {
        $conexion = Conexion::getInstancia();
        $dbh = $conexion->getDbh();
        $sql = "SELECT p.nombre_completo as maestro, m.nombre_materia, g.nombre_grupo 
                FROM carga_academica ca
                JOIN usuario u ON ca.fk_maestro = u.id
                JOIN persona p ON u.fk_persona = p.id
                JOIN materias m ON ca.fk_materia = m.id
                JOIN grupos g ON ca.fk_grupo = g.id";
        return $dbh->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}