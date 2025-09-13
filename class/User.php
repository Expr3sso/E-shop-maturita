<?php
    class User{
        public $id;
        public $firstName;
        public $lastName;
        public $email;
        public $password;
        public $phoneNumber;
        public $role; 
        public $create_date;

        public function setUser($firstName, $lastName, $email, $password, $role, $create_date, $id = NULL, $phoneNumber = null){

            $regexp = "/^[A-Za-zÁÉÍÓŮÚŽŠČŘĎŤŇáéíóůúžščřďťň]+$/";
            if(preg_match($regexp, $firstName)){$this->firstName = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');} 
            else{return 1;}

            $regexp = "/^[A-Za-zÁÉĚÍÓŮÚŽŠČŘĎŤŇáéěíóůúžščřďťň]+$/";
            if(preg_match($regexp, $lastName)){$this->lastName = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');} 
            else{return 2;}

            $regexp = "/^[A-Za-z0-9\-\_\.]+@[A-Za-z0-9\-\_\.]+$/";
            if(preg_match($regexp, $email)){$this->email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');}
            else{return 3;}

            $regexp = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/";
            if(preg_match($regexp, $password)){$this->password = password_hash($password, PASSWORD_DEFAULT);}
            else{return 4;}
            
            $this->role = $role;
            
            $this->create_date = $create_date;
            
            if($phoneNumber != null){
                $regexp = "/^[0-9]{9}$/";
                if(preg_match($regexp, $phoneNumber)){$this->phoneNumber = $phoneNumber;}
                else{return false;}
            }
            else{
                $this->phoneNumber = $phoneNumber;
            }

            $this->id = $id;

            return true;
        }

        public function editUser($id, $firstName, $lastName, $email, $phoneNumber, $role){
            $this->id = $id;

            $regexp = "/^[A-Za-zÁĚÉÍÓŮÚŽŠČŘĎŤŇáěéíóůúžščřďťň]+$/";
            if(preg_match($regexp, $firstName)){$this->firstName = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');} 
            else{return 1;}

            $regexp = "/^[A-Za-zÁĚÉÍÓŮÚŽŠČŘĎŤŇáěéíóůúžščřďťň]+$/";
            if(preg_match($regexp, $lastName)){$this->lastName = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');} 
            else{return 2;}

            $regexp = "/^[A-Za-z0-9\-\_\.]+@[A-Za-z0-9\-\_\.]+$/";
            if(preg_match($regexp, $email)){$this->email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');}
            else{return 3;}

            $regexp = "/^[0-9]{9}$/";
            if(preg_match($regexp, $phoneNumber)){$this->phoneNumber = $phoneNumber;}
            else{return 4;}

            $this->role = $role;

            return true;
        }

        public function editPass($password){
            $regexp = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/";
            if(preg_match($regexp, $password)){$this->password = password_hash($password, PASSWORD_DEFAULT);}
            else{return false;}

            return true;
        }

        public function editRole($role){
            $this->role = $role;

            return true;
        }
    } 
?>