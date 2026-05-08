<?php
require_once __DIR__ . '/../../vendor/autoload.php';

// Carga de variables de entorno con ruta absoluta corregida
$rutaBase = realpath(__DIR__ . '/../../');
$dotenv = Dotenv\Dotenv::createImmutable($rutaBase);
$dotenv->load();

class Conexion {
    private $dbh;
    private static $instancia;
    private $host = 'mysql'; 
    private $usuario = 'root';
    private $password;
    private $nombreBaseDatos = 'coba';

    public static function getInstancia() {
        if (!self::$instancia) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    private function __construct() {
        // Se obtiene 'password' desde el archivo .env
        $this->password = $_ENV['DB_PASSWORD'] ?? 'password'; 
        try {
            $this->dbh = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->nombreBaseDatos, $this->usuario, $this->password);
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public function getDbh() {
        return $this->dbh;
    }
}