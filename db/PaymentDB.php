<?php
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
        
    class PaymentDB{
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

        public function getPayments(){
            $request = "SELECT `id`, `name`, `added_at` FROM `payment`";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Payment");
            return $sql->fetchAll();
        }
    }
?>