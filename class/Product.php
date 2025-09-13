<?php
    class Product{
        public $id;
        public $name;
        public $title;
        public $image;
        public $category_id;
        public $added_at;
        public $price;
        public $quantity;


        public function setProduct($name, $title, $image, $category_id, $added_at, $id = null){
            $regexp = "/^[A-Za-zÁ-ž0-9\s]+$/";
            if(preg_match($regexp, $name)){$this->name = $name;} 
            else{return false;}   

            $this->title = $title;

            $this->image = $image;

            $this->category_id = $category_id;
            
            $this->added_at = $added_at;

            $this->id = $id;
        }

        public function setPrice($price){
            $this->price = $price;
        }

        public function setQuantity($quantity){
            $this->quantity = $quantity;
        }

        public function setId(int $id): void
        {
            $this->id = $id;
        }
    
        public function setName(string $name): void
        {
            $this->name = $name;
        }
    
        public function setTitle(string $title): void
        {
            $this->title = $title;
        }
    
        public function setImage(string $image): void
        {
            $this->image = $image;
        }
    
        public function setCategoryId(int $category_id): void
        {
            $this->category_id = $category_id;
        }
    
        public function setAddedAt(string $added_at): void
        {
            $this->added_at = $added_at;
        }

        public function vypis($cena){
            echo "<a href='productInfo.php?product=$this->id' class='productList-item'>
                        <div class='product-img'>
                            <img class='product-mainImg' src='productImg/$this->image'>
                        </div>
                        <h3>$this->name</h3>
                        <div class='product-text'>
                            <p>$this->title</p>
                        </div>
                        <div class='product-price'>
                            <strong>$cena Kč</strong>
                        </div>
                        <div class='product-buy'>
                            <form method='post'>
                                <input class='hiddenId' type='hidden' name='idProd' value='$this->id'>
                                <button type='submit' name='pridat' class='cart-button'><i class='fa fa-shopping-cart' style='font-size:24px; margin-left:-5px; margin-right:5px;'></i>Do košíku</button>
                            </form>   
                        </div>
                    </a>";
        }
        //! vypis se srdcem vedle buttonu
        /*public function vypis($cena){  
            echo "<a href='productInfo.php?product=$this->id' class='productList-item'>
                        <div class='product-img'>
                            <img class='product-mainImg' src='productImg/$this->image'>
                        </div>
                        <h3>$this->name</h3>
                        <div class='product-text'>
                            <p>$this->title</p>
                        </div>
                        <div class='product-price'>
                            <strong>$cena Kč</strong>
                        </div>
                        <div class='product-buy'>
                            <img src='images/srdce.svg'>
                            <form method='post'>
                                <input class='hiddenId' type='hidden' name='idProd' value='$this->id'>
                                <button type='submit' name='pridat' class='cart-button'><i class='fa fa-shopping-cart' style='font-size:24px; margin-left:-5px; margin-right:5px;'></i>Do košíku</button>
                            </form>   
                        </div>
                    </a>";
            }*/

        public function vypisAdmin($cena){
            echo "<div class='productList-item'>
                        <div class='product-img'>
                            <img class='product-mainImg' src='productImg/$this->image'>
                        </div>
                        <h3>$this->name</h3>
                        <div class='product-text'>
                            <p>$this->title</p>
                        </div>
                        <div class='product-price'>
                            <strong>$cena Kč</strong>
                        </div>
                        <div class='product-edit'>
                            <a href='editProduct.php?id=$this->id' class='upravitBtn'>Upravit</a>
                            <a href='deleteProduct.php?smazat=$this->id' class='upravitBtn'>Smazat</a>
                        </div>
                    </div>";
        }

        public function vypisSmazat($cena){
            echo "<div id='smazatItem' class='productList-item'>
                        <div class='product-img'>
                            <img class='product-mainImg' src='productImg/$this->image'>
                        </div>
                        <h3>$this->name</h3>
                        <div class='product-text'>
                            <p>$this->title</p>
                        </div>
                        <div class='product-price'>
                            <strong>$cena Kč</strong>
                        </div>
                        <div>
                            <form  method='post'><button type='submit' class='upravitBtn' name='smazatPotvrzeni'>Smazat</button></form>
                        </div>
                    </div>";
        }
    }
?>