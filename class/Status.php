<?php
    class Status{
        public $id;
        public $status;
        public $added_at;

        public function setDelivery($status, $added_at, $id = null){
            $this->id = $id;
            $this->status = $status;
            $this->added_at = $added_at;
        }
    }
?>