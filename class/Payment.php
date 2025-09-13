<?php
    class Payment{
        public $id;
        public $name;
        public $added_at;

        public function setPayment($name, $added_at, $id = null){
            $this->id = $name;
            $this->name = $name;
            $this->added_at = $added_at;
        }
    }
?>