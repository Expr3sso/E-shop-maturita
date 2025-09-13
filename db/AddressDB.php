<?php
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();   

    class AddressDB{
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

        public function insertAddress($address){
            try{
                $request = "INSERT INTO `address`(`id`, `user_id`, `country`, `street`, `post_code`, `city`) VALUES (null, :userId, :country, :street, :post_code, :city)";
                $sql = $this->conn->prepare($request);

                $sql->bindParam(":userId", $address->user_id);
                $sql->bindParam(":country", $address->country);
                $sql->bindParam(":street", $address->street);
                $sql->bindParam(":post_code", $address->post_code);
                $sql->bindParam(":city", $address->city);

                if ($sql->execute()) {
                    $lastInsertId = $this->conn->lastInsertId(); // Získání ID posledního vloženého záznamu
                    return $lastInsertId;
                } else {
                    return false;
                }
            }catch (PDOException $e){
                return false;
            }
        }

        public function getAddress($id){
            $request = "SELECT id, user_id, country, street, post_code, city FROM `address` WHERE user_id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Address");
            $address = $sql->fetch();
            if($address == null){
                return null;
            }
            else{
            return $address;
            }
        }

        public function editAddress($country, $street, $post_code, $city, $user_id){
            try{
                $request = "UPDATE `address` SET country=:country,street=:street,post_code=:post_code,city=:city WHERE user_id = :id";
                $sql = $this->conn->prepare($request);

                $sql->bindParam(":country", $country);
                $sql->bindParam(":street", $street);
                $sql->bindParam(":post_code", $post_code);
                $sql->bindParam(":city", $city);
                $sql->bindParam(":id", $user_id);

                $sql->execute();
                return true;
            } catch (PDOException $e){
                return false;
            }
        }
    }
?>