<?php 
    session_start();
    if(!isset($_SESSION["userId"])){header("Location: index.php");}
    
    if($_SESSION["role"] < 3){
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
                    <?php
                        include_once "class/Category.php";
                        include_once "db/CategoryDB.php";

                        $catDB = new CategoryDB();

                        $catParents = $catDB->getCategoriesParents();

                        foreach ($catParents as $cp) { ?>
                                <li>
                                    <a class="atop" href="categorySelectedIndex.php?cat=<?=$cp->id?>"><?=$cp->name?></a>
                                    <ul class="submenu">
                                    <?php 
                                        include_once "class/Category.php";
                                        include_once "db/CategoryDB.php";
                
                                        $catDB = new CategoryDB();

                                        $catChildren = $catDB->getCategoriesChildren($cp->id);

                                        foreach ($catChildren as $cc) { ?>
                                            <li>
                                                <a class="abot" href="categorySelectedIndex.php?cat=<?=$cc->id?>"><?= $cc->name ?></a>
                                            </li>
                                        <?php  }
                                    ?>
                                    </ul>
                                </li>
                        <?php  }
                    ?>
                    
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
            <div class="filterBtnss">
                <a href="https://kubistma21.mp.spse-net.cz/showOrders.php?filter=1" class="upravitBtn">Nejnovější</a>
                <a href="https://kubistma21.mp.spse-net.cz/showOrders.php?filter=2" class="upravitBtn">Nejstarší</a>
                <a href="https://kubistma21.mp.spse-net.cz/showOrders.php?filter=3" class="upravitBtn">Nejnižší cena</a>
                <a href="https://kubistma21.mp.spse-net.cz/showOrders.php?filter=4" class="upravitBtn">Nejvyšší cena</a>
            </div>
        </div>
        <section style="max-width: none !important;" class="productSection">
            <div style=" justify-content:center;" class="productList" id="orderos">
                <?php
                    include_once "class/Order.php";
                    include_once "class/User.php";
                    include_once "db/OrderDB.php";
                    include_once "db/UserDB.php";

                    $odb = new OrderDB();

                    if(isset($_GET["filter"])){
                        if($_GET["filter"] == 1){
                            $orders = $odb->getOrderByEmailDesc($_SESSION["email"]);
                        }
                        else if($_GET["filter"] == 2){
                            $orders = $odb->getOrderByEmail($_SESSION["email"]);
                        }
                        else if($_GET["filter"] == 3){
                            $orders = $odb->getOrderByEmailPriceAsc($_SESSION["email"]);
                        }
                        else if($_GET["filter"] == 4){
                            $orders = $odb->getOrderByEmailPriceDesc($_SESSION["email"]);
                        }
                        else{
                            $orders = $odb->getOrderByEmail($_SESSION["email"]);
                        }
                    }
                    else{
                        $orders = $odb->getOrderByEmail($_SESSION["email"]);
                    }
                    
                    if($orders != null){
                    foreach ($orders as $o) { 
                        $status = $odb->getStatus($o->id);
                    ?>
                        <div class="orderItem">
                            <h3>Id: <?=$o->id?></h3>
                            <p>Datum objednání: <?=$o->date?></p>
                            <p>Status objednávky: <?=$status->status?></p>
                            <p>Počet produktů: <?= $o->product_quantity ?></p>
                            <p>Celková cena: <?= number_format($o->price, 0, ',', ' ') ?> Kč</p>
                            <div class="buttonPole">
                                <a class="upravitBtn" href="productsOrderShow.php?id=<?=$o->id?>">Zobrazit produkty</a>
                            </div>
                        </div>
                <?php    }
                    }
                    else{
                        echo "<article><p>Nemáte žádné objednávky</p></article>";
                    }
                ?>
            </div>
        </section>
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

