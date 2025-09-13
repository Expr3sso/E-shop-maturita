<?php
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();

    class userDB{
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

        public function insertUser($user){
            $request = "INSERT INTO users(id, firstName, lastName, email, password, phoneNumber, role, create_date) VALUES (null,:name,:surname,:email,:password,:phoneNumber,:role,:createDate)";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":name", $user->firstName);
            $sql->bindParam(":surname", $user->lastName);
            $sql->bindParam(":email", $user->email);
            $sql->bindParam(":password", $user->password);
            $sql->bindParam(":phoneNumber", $user->phoneNumber);
            $sql->bindParam(":role", $user->role);
            $sql->bindParam(":createDate", $user->create_date);

            return $sql->execute();
        }

        public function verifyUser($email, $passwor){
            $request = "SELECT id, firstName, lastName, email, password, role FROM users WHERE email = :email LIMIT 1";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":email", $email);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "User");
            $user = $sql->fetch();

            if(!$user){
                return 1;
            }

            if(password_verify($passwor, $user->password)){return $user;}
            else{return 2;}
        }

        public function getUser($id){
            $request = "SELECT id, firstName, lastName, email, password, phoneNumber, role, create_date FROM users WHERE id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "User");
            $user = $sql->fetch();
            return $user;
        }

        public function editPassword($email, $password){
            $request = "UPDATE users SET password = :password WHERE email = :email";
            $sql = $this->conn->prepare($request);

            $password = password_hash($password, PASSWORD_DEFAULT);
            $sql->bindParam(":password", $password);
            $sql->bindParam(":email", $email);

            return $sql->execute();
        }

        public function editUser($user){
            try{ 
                $request = "UPDATE users SET firstName=:firstName, lastName=:lastName, email=:email, phoneNumber=:phoneNumber,role=:role WHERE id=:id";
                $sql = $this->conn->prepare($request);
                
                $sql->bindParam(":firstName", $user->firstName);
                $sql->bindParam(":lastName", $user->lastName);
                $sql->bindParam(":email", $user->email);
                $sql->bindParam(":phoneNumber", $user->phoneNumber);
                $sql->bindParam(":role", $user->role);
                $sql->bindParam(":id", $user->id);
                
                $sql->execute();
                return true;
            } catch (PDOException $e){
                return false;
            }
        }

        public function editUserPass($user){
            $request = "UPDATE users SET password=:password WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":password", $user->password);
            $sql->bindParam(":id", $user->id);

            return $sql->execute();
        }

        public function editUserRole($user){
            $request = "UPDATE users SET role=:role WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":role", $user->role);
            $sql->bindParam(":id", $user->id);

            return $sql->execute();
        }

        public function getAllUsers($id){
            $request = "SELECT id, firstName, lastName, email, password, phoneNumber, create_date FROM users WHERE id!=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "User");
            return $sql->fetchAll();
        }
    }
?>