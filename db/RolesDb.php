<?php
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();

    class RolesDb{
        private $conn;
        private $dsn;
        private $username;
        private $password;

        public function __construct(){
            $this->conn = new PDO($this->dsn, $this->username, $this->password);
            $this->dsn = $_ENV['DB_DSN'];
            $this->username = $_ENV['DB_USER'];
            $this->password = $_ENV['DB_PASS'];
        }

        public function getRole($id){
            $request = "SELECT id, name, permissions FROM `roles` WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Roles");
            $role = $sql->fetch();
            return $role;
        }

        public function getRoles(){
            $request = "SELECT id, name, permissions FROM `roles`";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Roles");
            return $sql->fetchAll();
        }
    }
?>