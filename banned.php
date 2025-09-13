<?php 
    session_start();

    if(isset($_SESSION["role"]) && $_SESSION["role"] != 1){
        header("Location:index.php");
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 style="font-size: 13em;">DOSTAL JSI BAN</h1>
    <a style="font-size: 7em;" href="logout.php">Můžeš se jenom odhlásit</a>
</body>
</html>