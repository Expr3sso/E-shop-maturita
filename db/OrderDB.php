<?php
    include_once "class/Product.php";

        require __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();

    class OrderDB{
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

        public function insertOrder($order){
            $request = "INSERT INTO `orders`(`id`, `user_id`, `status_id`, `delivery_id`, `payment_id`, `date`, `product_quantity`, `price`, `address_id`) VALUES 
            (null,:id, :statu, :delivery, :payment, :dat, :quantity, :price, :addre)";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $order->user_id);
            $sql->bindParam(":statu", $order->status_id);
            $sql->bindParam(":delivery", $order->delivery_id);
            $sql->bindParam(":payment", $order->payment_id);
            $sql->bindParam(":dat", $order->date);
            $sql->bindParam(":quantity", $order->product_quantity);
            $sql->bindParam(":price", $order->price);
            $sql->bindParam(":addre", $order->address_id);

            if ($sql->execute()) {
                $lastInsertId = $this->conn->lastInsertId(); // Získání ID posledního vloženého záznamu
                return $lastInsertId;
            } else {
                return false;
            }
        }

        public function insertProduct($pId, $orderId, $price, $quantity){
            $request = "INSERT INTO `order_has_products`(`product_id`, `order_id`, `product_price`, `quantity`) VALUES (:pid, :orderid, :price, :quantity)";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":pid", $pId);
            $sql->bindParam(":orderid", $orderId);
            $sql->bindParam(":price", $price);
            $sql->bindParam(":quantity", $quantity);

            return $sql->execute();
        }

        public function getProducts($id){
            $request = "SELECT DISTINCT product.id, product.name, product.title, product.image, product.category_id, product.added_at FROM product, `orders`, order_has_products 
            WHERE product.id = order_has_products.product_id AND order_has_products.order_id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Product");
            return $sql->fetchAll();
        }

        public function getQuantity($id, $pid){
            $request = "SELECT quantity FROM order_has_products WHERE order_has_products.order_id = :orderId AND order_has_products.product_id = :pid";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":orderId", $id);
            $sql->bindParam(":pid", $pid);

            $sql->execute();

            return $sql->fetchColumn();
        }

        public function getOrder($id){
            $request = "SELECT `id`, `user_id`, `status_id`, `delivery_id`, `payment_id`, `date`, `product_quantity`, `price`, `address_id` FROM `orders` WHERE id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetch();
        }

        public function getOrders(){
            $request = "SELECT `id`, `user_id`, `status_id`, `delivery_id`, `payment_id`, `date`, `product_quantity`, `price`, `address_id` FROM `orders`";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetchAll();
        }

        public function getStatus($id){
            include_once "class/Status.php";
            $request = "SELECT status.id, `status`, status.added_at FROM `status`, orders WHERE orders.status_id = status.id AND orders.id = :id";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":id", $id);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Status");
            return $sql->fetch();
        }

        public function getStatuses(){
            include_once "class/Status.php";
            $request = "SELECT status.id, `status`, status.added_at FROM `status`";
            $sql = $this->conn->prepare($request);

            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Status");
            return $sql->fetchAll();
        }

        public function getOrderByStatus($status){
            $request = "SELECT orders.id, orders.user_id, orders.status_id, orders.delivery_id, orders.payment_id, orders.date, orders.product_quantity, orders.price, orders.address_id 
            FROM orders, status WHERE orders.status_id = status.id AND status.id = :status";
            $sql = $this->conn->prepare($request);

            $sql->bindParam(":status", $status);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetchAll();
        }

        public function getOrderByEmail($email){
            $regexp = "/^[A-Za-z0-9\-\_\.]+@[A-Za-z0-9\-\_\.]+$/";
            if(preg_match($regexp, $email)){$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');}
            else{return false;}
            
            $request = "SELECT orders.id, orders.user_id, orders.status_id, orders.delivery_id, orders.payment_id, orders.date, orders.product_quantity, orders.price, orders.address_id 
            FROM orders, users WHERE orders.user_id = users.id AND users.email = :email";
            $sql = $this->conn->prepare($request);

            //$email = "'@".$email."@'";
            $sql->bindParam(":email", $email);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetchAll();
        }

        public function getOrderByEmailDesc($email){
            $regexp = "/^[A-Za-z0-9\-\_\.]+@[A-Za-z0-9\-\_\.]+$/";
            if(preg_match($regexp, $email)){$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');}
            else{return false;}
            
            $request = "SELECT orders.id, orders.user_id, orders.status_id, orders.delivery_id, orders.payment_id, orders.date, orders.product_quantity, orders.price, orders.address_id 
            FROM orders, users WHERE orders.user_id = users.id AND users.email = :email ORDER BY orders.id DESC";
            $sql = $this->conn->prepare($request);

            //$email = "'@".$email."@'";
            $sql->bindParam(":email", $email);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetchAll();
        }

        public function getOrderByEmailPriceAsc($email){
            $regexp = "/^[A-Za-z0-9\-\_\.]+@[A-Za-z0-9\-\_\.]+$/";
            if(preg_match($regexp, $email)){$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');}
            else{return false;}
            
            $request = "SELECT orders.id, orders.user_id, orders.status_id, orders.delivery_id, orders.payment_id, orders.date, orders.product_quantity, orders.price, orders.address_id 
            FROM orders, users WHERE orders.user_id = users.id AND users.email = :email ORDER BY orders.price ASC";
            $sql = $this->conn->prepare($request);

            //$email = "'@".$email."@'";
            $sql->bindParam(":email", $email);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetchAll();
        }

        public function getOrderByEmailPriceDesc($email){
            $regexp = "/^[A-Za-z0-9\-\_\.]+@[A-Za-z0-9\-\_\.]+$/";
            if(preg_match($regexp, $email)){$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');}
            else{return false;}
            
            $request = "SELECT orders.id, orders.user_id, orders.status_id, orders.delivery_id, orders.payment_id, orders.date, orders.product_quantity, orders.price, orders.address_id 
            FROM orders, users WHERE orders.user_id = users.id AND users.email = :email ORDER BY orders.price DESC";
            $sql = $this->conn->prepare($request);

            //$email = "'@".$email."@'";
            $sql->bindParam(":email", $email);
            $sql->execute();

            $sql->setFetchMode(PDO::FETCH_CLASS, "Order");
            return $sql->fetchAll();
        }

        public function deleteOrder($id){
            $request1 = "DELETE FROM `order_has_products` WHERE order_has_products.order_id = :id";
            $sql = $this->conn->prepare($request1);

            $sql->bindParam(":id", $id);
            if($sql->execute() == false){
                return false;
            }

            $request2 = "DELETE FROM `orders` WHERE orders.id = :id2";
            $sql = $this->conn->prepare($request2);

            $sql->bindParam(":id2", $id);
            return $sql->execute();
        }

    }
?>