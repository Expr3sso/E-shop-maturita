<?php
    class Delivery{
        public $id;
        public $name;
        public $price;
        public $added_at;

        public function setDelivery($name, $price, $added_at, $id = null){
            $this->id = $name;
            $this->name = $name;
            $this->price = $price;
            $this->added_at = $added_at;
        }
    }
?>