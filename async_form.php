<?php
session_start();

include_once "class/User.php";
include_once "db/UserDB.php";
$db = new UserDB();

if (isset($_POST["email1"])) {
    $user = $db->verifyUser($_POST["email1"], $_POST["password1"]);

    if(!is_numeric($user)){
        $_SESSION["userId"] = $user->id;
        $_SESSION["firstName"] = $user->firstName;
        $_SESSION["lastName"] = $user->lastName;
        $_SESSION["email"] = $user->email;
        $_SESSION["role"] = $user->role;

        if ($_SESSION["role"] == 1) {
            echo json_encode(["success" => false, "message" => "banned"]);
            exit();
        }

        echo json_encode(["success" => true]);
        exit();
    }
    if($user == 1){
        echo json_encode(["success" => false, "message" => "Neplatný e-mail"]);
        exit();
    }
    else if($user == 2){
        echo json_encode(["success" => false, "message" => "Špatné heslo"]);
        exit();
    }
}

if (isset($_POST["email2"])) {
    $user = new User();
    if ($_POST["password2"] == $_POST["password3"]) {
        $date = date('Y/m/d H:i:s');
        $overeni = $user->setUser($_POST["name"], $_POST["lastname"], $_POST["email2"], $_POST["password2"], 3, $date, null, null);
        if (!is_numeric($overeni)) { //chyba v setuser?
            $overeni = $db->insertUser($user);
            echo json_encode(["success" => true]);
            exit();
        }
        else{
            switch ($overeni) {
                case 1:
                    echo json_encode(["success" => false, "message" => "Zadal/a jste špatné jméno"]);
                    exit();
                    break;
                case 2:
                    echo json_encode(["success" => false, "message" => "Zadal/a jste špatné příjmení"]);
                    exit();
                    break;
                case 3:
                    echo json_encode(["success" => false, "message" => "Zadal/a jste špatný e-mail"]);
                    exit();
                break;
                case 4:
                    echo json_encode(["success" => false, "message" => "Heslo nesplňuje požadavky. Min. 8 znaků (1 velké a malé písmeno, 1 číslice)"]);
                    exit();
                    break;            
                default:
                    break;
            }
        }       
    }
    else{
        echo json_encode(["success" => false, "message" => "Hesla se neshodují"]);
        exit();
    }
}


if(isset($_POST["idProd"])){
    $i = $_POST["idProd"];
    $qty = $_SESSION["qty"][$i] + 1;       
    $_SESSION["cart"][$i] = $i;
    $_SESSION["qty"][$i] = $qty;
}
