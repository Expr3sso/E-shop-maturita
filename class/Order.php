<?php
    class Order{
        public $id;
        public $user_id; 
        public $status_id; 
        public $delivery_id; 
        public $payment_id; 
        public $date;
        public $product_quantity;
        public $price; 
        public $address_id;

        public function setOrder($user_id, $status_id, $delivery_id, $payment_id, $date, $product_quantity, $price, $address_id, $id = null){
            $this->id = $id;
            $this->user_id = $user_id;
            $this->status_id = $status_id;
            $this->delivery_id = $delivery_id;
            $this->payment_id = $payment_id;
            $this->date = $date;
            $this->product_quantity = $product_quantity;
            $this->price = $price;
            $this->address_id = $address_id;
        }

    }
?>