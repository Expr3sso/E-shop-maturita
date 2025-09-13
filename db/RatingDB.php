<?php
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
        
    class RatingDB{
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

        public function insertRating($rating){
            $request = "INSERT INTO `rating`(`id`, `comment`, `stars`, `product_id`, `user_id`, `added_at`) 
                            VALUES (NULL, :comment, :stars, :product_id, :user_id, :added_at)";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":comment", $rating->comment);
            $sql->bindParam(":stars", $rating->stars);
            $sql->bindParam(":product_id", $rating->product_id);
            $sql->bindParam(":user_id", $rating->user_id);
            $sql->bindParam(":added_at", $rating->added_at);

            return $sql->execute();
        }

        public function updateRating($rating){
            $request = "UPDATE `rating` SET `comment`=:comment,`stars`=:stars,`added_at`=:added_at WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":comment", $rating->comment);
            $sql->bindParam(":stars", $rating->stars);
            $sql->bindParam(":added_at", $rating->added_at);
            $sql->bindParam(":id", $rating->id);

            return $sql->execute();
        }

        public function getRatings($id){
            $request = "SELECT DISTINCT * FROM rating WHERE product_id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Rating");
            return $sql->fetchAll();
        }

        public function removeRating($id){
            $request = "DELETE FROM `rating` WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            return $sql->execute();
        }
    }
?>