<?php
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();

    class CategoryDB{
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

        public function insertCategory($category){
            try{
                if($category->name != null){
                    if(strlen($category->name) > 254){
                        return false;
                    }
                }else{
                    return false;
                }

                $request = "INSERT INTO category(id, name, parent_id, added_at) VALUES (:id, :name, :parentId, :createDate)";
                $sql = $this->conn->prepare($request);
                
                $sql->bindParam(":id", $category->id);
                $sql->bindParam(":name", $category->name);
                $sql->bindParam(":parentId", $category->parent_id);
                $sql->bindParam(":createDate", $category->added_at);
                
                if ($sql->execute()) {
                    $lastInsertId = $this->conn->lastInsertId(); // Získání ID posledního vloženého záznamu
                    return $lastInsertId;
                } else {
                    return false;
                }
            }catch(PDOException $e){
                return false;
            }
        }

        public function editCat($category){
            try{
                if($category->name != null){
                    if(strlen($category->name) > 254){
                        return false;
                    }
                }else{
                    return false;
                }

                $request = "UPDATE `category` SET `name`=:name,`parent_id`=:parentId WHERE id=:id";
                $sql = $this->conn->prepare($request);

                $sql->bindParam(":name", $category->name);
                $sql->bindParam(":parentId", $category->parent_id);
                $sql->bindParam(":id", $category->id);

                return $sql->execute();
            }catch(PDOException $e){
                return false;
            }
        }

        public function deleteCat($id){
            $request = "DELETE FROM `category` WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            return $sql->execute();
        }

        public function getCategories(){
            $request = "SELECT id, name, parent_id, added_at from category";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetchAll();
        }

        public function getCategoriesAsc(){
            $request = "SELECT id, name, parent_id, added_at from category ORDER BY category.name ASC";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetchAll();
        }

        public function getCategoriesDesc(){
            $request = "SELECT id, name, parent_id, added_at from category ORDER BY category.name DESC";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetchAll();
        }

        public function getCategoriesParents(){
            $request = "SELECT id, name, parent_id, added_at from category WHERE parent_id = 0";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetchAll();
        }

        public function getCategoriesChildren($id){
            $request = "SELECT id, name, parent_id, added_at from category WHERE parent_id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetchAll();
        }
        

        public function getCategory($id){
            $request = "SELECT id, name, parent_id, added_at from category WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetch();
        }

        public function getCatByParent($id){
            $request = "SELECT id, name, parent_id, added_at from category WHERE parent_id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetchAll();
        }

        public function getParent($id){
            $request = "SELECT id, name, parent_id, added_at from category WHERE category.id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Category");
            return $sql->fetch();
        }
    }
?>