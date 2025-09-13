<?php
    session_start();
    unset($_SESSION["userId"]);
    unset($_SESSION["firstName"]);
    unset($_SESSION["lastName"]);
    unset($_SESSION["email"]);
    unset($_SESSION["role"]);
    unset($_SESSION["cart"]);
    unset($_SESSION["qty"]);
    header("Location: index.php");
?>