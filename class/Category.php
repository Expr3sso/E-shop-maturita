<?php
    class Category{
        public $id;
        public $name;
        public $parent_id;
        public $added_at;

        public function setCategory($name, $parent_id, $added_at, $id = null){
            $regexp = "/^[A-Za-zÁ-ž\s]+$/";
            if(preg_match($regexp, $name)){$this->name = $name;} 
            else{return false;}
            $this->parent_id = $parent_id;
            $this->added_at = $added_at;
            $this->id = $id;
        }

        public function vypisAdmin($parent){
            if($parent == null){
                $parentName = "Žádná";
            }
            else{
                $parentName = $parent->name;
            }
            echo "<div class='catItem'>
                        <div class='catItemName'>
                            <h3>$this->name</h3>
                        </div>
                        <div class='catParentName'>
                            <h4>Název nadkategorie</h4>
                            <p>$parentName</p>
                        </div>
                        <a style='margin-bottom:10px; text-align:center;' href='editCategory.php?id=$this->id' class='upravitBtn'>Upravit</a>
                        <a style='text-align:center;' href='deleteCategory.php?smazat=$this->id' class='upravitBtn'>Smazat</a>
                    </div>";
        }

        public function vypisSmazat($parent){
            if($parent == null){
                $parentName = "Žádná";
            }
            else{
                $parentName = $parent->name;
            }
            echo "<div class='catItem'>
                        <div class='catItemName'>
                            <h3>$this->name</h3>
                        </div>
                        <div class='catParentName'>
                            <h4>Název nadkategorie</h4>
                            <p>$parentName</p>
                        </div>
                        <form  method='post'><button type='submit' class='upravitBtn' name='smazat'>Smazat</button></form>
                    </div>";
        }
    }

    
?>