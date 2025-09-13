<?php
    class Address{
        public $id;
        public $user_id;
        public $country;
        public $street;
        public $post_code;
        public $city;

        public function setAddress($user_id, $country, $street, $post_code, $city, $id = null){
            $this->user_id = $user_id;
            $regexp = "/^[A-Za-zÁ-ž\s]+$/";
            if(preg_match($regexp, $country)){$this->country = $country;} 
            else{return 1;}   
            $regexp = "/^[A-Za-zÁ-ž0-9\s]+$/";
            if(preg_match($regexp, $street)){$this->street = $street;} 
            else{return 2;}   
            $regexp = "/^[0-9]{5}$/";
            if(preg_match($regexp, $post_code)){$this->post_code = $post_code;} 
            else{return 3;} 
            $regexp = "/^[A-Za-zÁ-ž0-9\s]+$/";
            if(preg_match($regexp, $city)){$this->city = $city;} 
            else{return 4;}     
            $this->id = $id;

            return true;
        }

    }
?>