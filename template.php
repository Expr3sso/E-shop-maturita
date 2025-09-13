<?php 
    session_start();
    if(!isset($_SESSION["userId"])){header("Location: index.php");}
    if($_SESSION["role"] < 4){
        header("Location:profile.php");
    }

    if($_SESSION["role"] == 1){
        header("Location:banned.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elektro E-shop</title>
    <link rel="icon" href="images/Icon_laptop.png">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/profile.css">
    
</head>
<body id="body">
    <header id="header">
        <div class="header">
            <div class="header-top">
                <div class="main-title">
                    <a href="index.php"><img src="images/Logo.png" alt=""><h1>Elektro E-shop</h1></a>   
                </div>
                <div class="header-items">
                    <div class="searchBar">
                        <input type="text" placeholder="Hledat produkt">
                        <img id="searchImg" onclick="search()" src="images/lupa.svg" alt="Vyhledat">
                    </div>
                    <div class="header-end">
                        <div class="account">
                            
                            <?php     
                                if(isset($_SESSION["userId"])){
                                    echo "<a class='profileAhref' href='profile.php'><img href='profile.php' src='images/user-pikto.svg' alt='user piktogram'> {$_SESSION['firstName']}</a>";
                                }
                                else{
                            ?> 
                                <a href="javascript:loginShow();"><img href='profile.php' src='images/user-pikto.svg' alt='user piktogram'>Přihlásit se</a>
                                <?php
                                }
                            ?>
                        </div>
                        <div class="cart">
                        <div class="bublina"><?php
                                include_once "class/Product.php";
                                include_once "db/ProductDB.php";

                                $db = new ProductDB();

                                $amount = 0;
                                foreach ($_SESSION["cart"] as $p) {
                                    $p = $db->getProduct($p);
                                    $amount += intVal($_SESSION["qty"][$p->id]);

                                }
                                    if($amount > 9){
                                        echo "9+";
                                    }
                                    else{
                                        echo $amount;
                                    }
                            ?></div>  
                            <a class="cartAhref" href="cart.php"><img src="images/kosik-pikto.svg" alt="piktogram košíku"> Košík</a>
                        </div>
                    </div>
                </div>
                
                <div class="ham-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="navmenu">  
                <ul class="topmenu">
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                            <li>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Kategorie</a>
                        <ul class="submenu">
                            <li>
                                <a href="#">Kategorie</a>
                                <a href="#">Kategorie</a>
                                <a href="#">Kategorie</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    
    <?php 
    include_once "class/User.php";
    include_once "db/UserDB.php";
    include_once "class/Roles.php";
    include_once "db/RolesDb.php";

    $db = new UserDB();
    $rolesDb = new RolesDb();

    $role = $rolesDb->getRole($_SESSION["role"]);
    $user = $db->getUser($_SESSION["userId"]);
    ?>
    <main id="main">
        <div class="main-content" style="height: auto; display:flex; flex-direction:column;">
            <div class="profileTitle">
                <p class="profileLogTitle">Přihlášen jako <strong><?= $_SESSION["firstName"];?> <?= $_SESSION["lastName"];?></strong><br> <?= $role->name;?></p>
                <p class="profileLogout"><a style="margin-right:20px;" href="profile.php">Zpět</a><a href="logout.php">Odhlásit se</a></p>
           </div>
            <section class="adminSection">
                
            </section>
        </div>
    </main>
    <footer>
        <div class="footer">
            <div class="address">
                <h3>Elekto E-shop</h3>
                <p>Ulice 2/5161</p>
                <p>530 03 Pardubice 1</p>
                <p>IČ: 12345678</p>
                <p>DIČ: CZ12345678</p>
            </div>
            <div class="footer-pictograms">
                <h3>Kontakty</h3>
                <article><img src="images/phone.svg" alt=""><p>+420 123 456 789</p></article>
                <article><img src="images/email.svg" alt=""><p>expr3ss1@seznam.cz</p></article>
                <h3>Naše sociální sítě</h3>
                <article class="picto-row"><img src="images/instagram.svg" alt=""> <img src="images/youtube.svg" alt=""> <img src="images/Facebook.svg" alt=""></article>
            </div>
            <div class="map">
                <h3>Kde nás najdete</h3>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1115.9233510054248!2d15.778688195882225!3d50.03744532924727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470dcced2c0f99a9%3A0x13e68abed8193137!2sSP%C5%A0E%20a%20VO%C5%A0%20Pardubice!5e1!3m2!1scs!2scz!4v1730278747155!5m2!1scs!2scz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </footer>
    <script src="script/index.js"></script>
</body>
</html>

