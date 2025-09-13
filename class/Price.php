<?php
    class Price{
        public $id;
        public $product_id;
        public $price;
        public $date;

        public function setPrice($product_id, $price, $date, $id = null){
            $this->id = $id;
            $this->product_id = $product_id;
            $this->price = $price;
            $this->date = $date;
        }

    }
?>