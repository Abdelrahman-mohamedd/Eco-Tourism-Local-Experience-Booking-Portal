<?php
class DBController {
   
    private static $instance = null;

    public $dbUser = "root";
    public $dbHost = "localhost";
    public $dbPassword = "";
    public $dbName = "ecotourisem";
    public $connection;

   
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new DBController();
        }
        return self::$instance;
    }

   
    public function getConnection() {
        return $this->connection;
    }

    public function __construct() {
        $this->OpenConnection();
    }

    public function OpenConnection() {
        $this->connection = new mysqli($this->dbHost, $this->dbUser, $this->dbPassword, $this->dbName);
        if ($this->connection->connect_error) {
            return false;
        } else {
            return true;
        }
    }

    public function closeConnection() {
        if ($this->connection) {
            $this->connection->close();
        } else {
            echo "connection is not opened";
        }
    }

    public function select($qry) {
        $result = $this->connection->query($qry);
        if (!$result) {
            echo "Error : " . $this->connection->error;
            return false;
        } else {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function insert($qry) {
        $result = $this->connection->query($qry);
        if (!$result) {
            echo "Error : " . $this->connection->error;
            return false;
        } else {
            return $this->connection->insert_id;
        }
    }
}
?>