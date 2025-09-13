<?php
    class Rating{
        public $id;
        public $comment;
        public $stars;
        public $product_id;
        public $user_id;
        public $added_at;

        public function setRating($stars, $product_id, $user_id, $added_at, $id = null, $comment = null){
            $this->id = $id;
            /*$regexp = "/^[A-Za-zÁ-ž0-9\s\\,\\.\\(\\)\\?\\!]+$/";
            if(preg_match($regexp, $comment)){$this->comment = $comment;} 
            else{return false;}*/
            $this->comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');   
            $this->stars = $stars;
            $this->product_id = $product_id;
            $this->user_id = $user_id;
            $this->added_at = $added_at;

            return true;
        }

    }
?>