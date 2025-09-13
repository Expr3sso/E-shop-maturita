<?php
session_start();

if (isset($_POST['qty'])) {
    $id = intval($_POST['id']);
    $_SESSION["qty"][$id] = intval($_POST['qty']);
    if($_SESSION["qty"][$id] <= 0){
        unset($_SESSION["qty"][$id]);
        unset($_SESSION["cart"][$id]);
        unset($_SESSION["amounts"][$id]);
    }
}
?>