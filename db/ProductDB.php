<?php
    include_once "class/Price.php";
        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();

    class ProductDB{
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

        public function insertProduct($product){
            try {
                if(strlen($product->name) > 254 || strlen($product->title) > 450){
                    return false;
                }
                $request = "INSERT INTO `product`(`id`, `name`, title, `image`, `category_id`, `added_at`) VALUES (null, :name, :title, :image, :categoryId, :createDate)";
                $sql = $this->conn->prepare($request);
                
                $sql->bindParam(":name", $product->name);
                $sql->bindParam(":title", $product->title);
                $sql->bindParam(":image", $product->image);
                $sql->bindParam(":categoryId", $product->category_id);
                $sql->bindParam(":createDate", $product->added_at);
                
                $sql->execute();
                $lastInsertId = $this->conn->lastInsertId(); // Získání ID posledního vloženého záznamu
                return $lastInsertId;

            }catch (PDOException $e) {
                return false;
            } 
        }

        public function getProductSearch($nazev){
            $nazev = "%".$nazev."%";
            $nazevOsetreny = htmlspecialchars($nazev);
            $request = "SELECT `id`, `name`, `title`, `image`, `category_id`, `added_at` FROM `product` WHERE product.name LIKE :nazev ORDER BY product.name";
            $sql = $this->conn->prepare($request);
        
            $sql->bindParam(":nazev", $nazevOsetreny);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetchAll();
        }

        public function getProducts(){
            $request = "SELECT `id`, `name`, title, `image`, `category_id`, `added_at` FROM `product`";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetchAll();
        }

        public function getProductsByPrice($filtr, $min = null, $max = null){
            if($filtr == 1){
                $request = "SELECT product.id, product.name, product.title, product.image, product.category_id, product.added_at FROM product, price_history WHERE product.id = price_history.product_id ORDER BY price_history.price DESC";
            }
            else if($filtr == 2){
                $request = "SELECT product.id, product.name, product.title, product.image, product.category_id, product.added_at FROM product, price_history WHERE product.id = price_history.product_id ORDER BY price_history.price ASC";
            }
            else if($filtr == 3){
                $request = "SELECT product.id, product.name, product.title, product.image, product.category_id, product.added_at FROM product ORDER BY product.name ASC";
            }
            else if($filtr == 4){
                $request = "SELECT product.id, product.name, product.title, product.image, product.category_id, product.added_at FROM product, price_history WHERE product.id = price_history.product_id AND price_history.price BETWEEN :min AND :max ORDER BY price_history.price ASC";
            }
            else if($filtr == 5){
                $request = "SELECT product.id, product.name, product.title, product.image, product.category_id, product.added_at FROM product ORDER BY product.name DESC";
            }
            $sql = $this->conn->prepare($request);

            if($min != null && $max != null){
                $sql->bindParam(":min", $min);
                $sql->bindParam(":max", $max);
            }

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetchAll();
        }

        public function getProductsOrder($razeni){
            if($razeni == "ASC"){
                $request = "SELECT `id`, `name`, title, `image`, `category_id`, `added_at` FROM `product` ORDER BY product.name ASC";
            }
            else{
                $request = "SELECT `id`, `name`, title, `image`, `category_id`, `added_at` FROM `product` ORDER BY product.name DESC";
            }
            
            $sql = $this->conn->prepare($request);


            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetchAll();
        }

        public function editProduct($product){
            $request = "UPDATE `product` SET name=:name, title=:title, image=:image, category_id=:categoryId WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":name", $product->name);
            $sql->bindParam(":title", $product->title);
            $sql->bindParam(":image", $product->image);
            $sql->bindParam(":categoryId", $product->category_id);
            $sql->bindParam(":id", $product->id);

            return $sql->execute();
        }

        public function getProduct($id){
            $request = "SELECT `id`, `name`, title, `image`, `category_id`, `added_at` FROM `product` WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetch();
        }

        public function removeProduct($id){
            $this->removePrice($id);
            $request = "DELETE FROM product WHERE id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            header("Location:productsAdmin.php");
        }

        public function getProductsByCat($id){
            $request = "SELECT `id`, `name`, title, `image`, `category_id`, `added_at` FROM `product` WHERE category_id=:id";
            $sql = $this->conn->prepare($request);
            
            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetchAll();
        }

        public function getProductsByCatFiltr($id, $filtr){

        }

        public function insertPrice($price){
            $request = "INSERT INTO `price_history`(`id`, `product_id`, `price`, `date`) VALUES (null, :id, :price, :date)";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $price->product_id);
            $sql->bindParam(":price", $price->price);
            $sql->bindParam(":date", $price->date);

            $sql->execute();
        }

        public function getPrice($id){
            $request = "SELECT `id`, `product_id`, `price`, `date` FROM `price_history` WHERE product_id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Price");
            return $sql->fetch();
        }

        public function removePrice($id){
            $request = "DELETE FROM `price_history` WHERE product_id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);
            $sql->execute();
        }

        public function editPrice($id, $price){
            $request = "UPDATE `price_history` SET `price`=:price WHERE product_id=:id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":price", $price);
            $sql->bindParam(":id", $id);
            $sql->execute();
        }

        public function getOrderProducts($id){
            $request = "SELECT DISTINCT product.id, product.name, product.title, product.image, product.category_id, product.added_at, 
            order_has_products.quantity, order_has_products.product_price FROM `product`, orders, order_has_products 
            WHERE product.id = order_has_products.product_id AND order_has_products.order_id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);
            $sql->execute();

            $results = $sql->fetchAll(PDO::FETCH_ASSOC);
            $products = [];
        
            foreach ($results as $row) {
                $product = new Product();
                $product->setId($row['id']);
                $product->setName($row['name']);
                $product->setTitle($row['title']);
                $product->setImage($row['image']);
                $product->setCategoryId($row['category_id']);
                $product->setAddedAt($row['added_at']);
                $product->setQuantity($row['quantity']);
                $product->setPrice($row['product_price']);
        
                $products[] = $product;
            }
        
            return $products;
        }
    }
?>