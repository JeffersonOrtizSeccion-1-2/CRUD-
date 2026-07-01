 <?php
class Conexion {
    private $host = "localhost";
    private $user = "root";
    private $pass = "root";
    private $db = "inventariodb";

    public function conexion() {
        return new PDO("mysql:host=$this->host;dbname=$this->db", $this->user, $this->pass);
    }

    public function cerrar() {
        return null;
    }
}
?>