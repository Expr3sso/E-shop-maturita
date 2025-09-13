<?php
    class Roles{
        public $id;
        public $name;
        public $permissions;

        public function setRole($name, $permissions, $id = null){
            $this->name = $name;
            $this->permissions = $permissions;
            $this->id = $id;
        }
    }
?>