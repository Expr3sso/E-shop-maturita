<?php 
    session_start();

    if(isset($_SESSION["role"]) && $_SESSION["role"] == 1){
        header("Location:banned.php");
    }

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = array();
    }

    if(!isset($_SESSION["cart"])){
        $_SESSION["cart"] = array();
        $_SESSION["qty"] = array();
    }

    if(isset($_POST["pridat"]) && isset($_SESSION["role"]) && $_SESSION["role"] > 2){
        $i = $_POST["idProd"];
        $qty = $_SESSION["qty"][$i] + 1;       
        $_SESSION["cart"][$i] = $i;
        $_SESSION["qty"][$i] = $qty;

        header('location: cart.php');
    }

    if(isset($_GET["filtr"])){
        if(!is_numeric($_GET["filtr"]) || $_GET["filtr"] > 5){
            header("Location:index.php");
        }
    }

    if(isset($_SESSION["success"])){
        $string = "Location:https://kubistma21.mp.spse-net.cz/productsOrderShow.php?id=".$_SESSION["success"];
        unset($_SESSION["success"]);
        header($string);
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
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
                        <input class="search" type="text" placeholder="Hledat produkt" value="<?php if(isset($_GET["search"])){echo htmlspecialchars($_GET["search"], ENT_QUOTES) ;} ?>">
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
                            <a class="cartAhref" href="cart.php"><img src="images/kosik-pikto.svg" alt="piktogram košíku">Košík</a>
                        </div>
                    </div>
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
    
    <dialog id="popupbox" class="popLogin">
        <div  class="prihlaseniRegistrace">
            <div class="loginAhref">
                <a class="loginat" href="javascript:loginForm();">Přihlášení</a>
            </div>
            <div class="registerAhref">
                <a class="registrat" href="javascript:registerForm();">Registrace</a>
            </div>
        </div>     
        <div id="loginForm">    
            <p style="color: red;" class="errorHlaska"></p>
            <div id="form1" class="Login" name="login">     
                <label for="email">Přihlašovací e-mail <strong>*</strong></label><br>
                <input class="email" type="text" name="email" value="@" required><br>

                <label for="password">Heslo <strong>*</strong></label><br>
                <input class="password" type="password" name="password" required><br>

                <p class="prihlasitBtn">Přihlásit se</p><br>         
            </div>
        </div>

        <div id="registerForm" style="display: none;">
            <p style="color: red;" class="errorHlaska2"></p>
            <div id="form2" class="Login" name="register">  
                <div class="inputRow">
                    <div class="inputColumn">
                        <label for="firstName">Jméno <strong>*</strong></label>
                        <input class="name" type="text" name="firstName" required> 
                    </div>
                    
                    <div class="inputColumn2">
                        <label for="lastName">Příjmení <strong>*</strong></label>
                        <input class="lastname" type="text" name="lastName">
                    </div>                 
                </div>     

                <label for="email">E-mail <strong>*</strong></label><br>
                <input class="email2" type="text" name="email" value="@" required><br>

                <label for="password">Heslo <strong>*</strong></label><br>
                <input class="password1" type="password" name="password" required><br>

                <label for="password2">Potvrzení hesla <strong>*</strong></label><br>
                <input class="password2" type="password" name="password2" required><br>

                <p class="registerBtn">Zaregistrovat se</p><br>      
            </div>
        </div>

            <div class="zavritLogin">
                <a href="javascript:loginHide();">Zavřít</a>
            </div>
    </dialog>
    <style>
        .inputColumn{
            display: flex;
            flex-direction: column;
        }

        .inputColumn2{
            display: flex;
            flex-direction: column;
            margin-left: 20px;
        }

        .inputRow{
            display: flex;
            flex-direction: row;
        }

        #popupbox{
            opacity:0; 
            position:fixed; 
            visibility: hidden;
            width:50%;
            height:70dvh;
            z-index:1; 
            top: 15%;
            transition:0.5s;
            background-color: whitesmoke;
            display:flex;
            align-items:center;
            justify-content:center;
            border: 1px solid #010101;
            border-radius: 5px;
            flex-direction: column;
        }

        #popupbox.active{
            top: 15%;
        }

        #popupbox strong{
            color: red;
        }

        #loginForm{
            display: flex;
            flex-direction: column;
        }

        #registerForm{
            display: flex;
            flex-direction: column;
        }
    </style>

    <main id="main">
        <div class="main-content">
            <div class="filter-container">
            <div class="filters">
                <div class="filtr-title">
                    <p>Cena</p>
                </div>
                <div class="wrapper">
                    <div class="slider">
                        <div class="progress"></div>
                    </div>
                    <div class="range-input">
                    <?php 
                            include_once "class/Product.php";
                            include_once "db/ProductDB.php";

                            $db = new ProductDB();
                            $products = $db->getProducts();
                            
                            $cenaMax = 0;
                            $cenaMin = 0;

                            foreach ($products as $p) {
                                $cena = $db->getPrice($p->id);
                                if($cena->price > $cenaMax){
                                    $cenaMax = $cena->price;
                                }
                                if($cena->price < $cenaMin || $cenaMin == 0){
                                    $cenaMin = $cena->price;
                                }
                            }
                            
                        ?>
                        <input type="range" class="range-min" min="<?=$cenaMin?>" max="<?=$cenaMax?>" value="<?php if(isset($_GET["min"])){if(is_numeric($_GET["min"])){echo $_GET["min"];}} else{echo $cenaMin;} ?>" step="1">
                        <input type="range" class="range-max" min="<?=$cenaMin?>" max="<?=$cenaMax?>" value="<?php if(isset($_GET["max"])){if(is_numeric($_GET["max"])){echo $_GET["max"];}} else{echo $cenaMax;} ?>" step="1">
                    </div>
                    <div class="price-input">
                        <div class="field">
                            <input id="minPrice" type="number" oninput="validateInput(this)" class="input-min" min="<?php if(is_numeric($cenaMin)){echo $cenaMin;}?>" max="<?=$cenaMax - 1000?>" value="<?php if(isset($_GET["min"])){if(is_numeric($_GET["min"])){echo $_GET["min"];}} else{echo $cenaMin;} ?>">
                        </div>
                        <div class="separator">až</div>
                        <div class="field">
                            <input id="maxPrice" type="number" oninput="validateInput(this)" class="input-max" min="<?php if(is_numeric($cenaMin)){echo $cenaMin+1000;}?>" max="<?=$cenaMax?>" value="<?php if(isset($_GET["max"])){if(is_numeric($_GET["max"])){echo $_GET["max"];}} else{echo $cenaMax;} ?>">
                            <span style="font-size: 19px;">Kč</span>
                        </div>
                    </div>
                    <div class="filtrace">
                        <a id="filterLink" class="pricefilter" style="margin-top: -1.75rem !important; margin-bottom: 2rem;" href="index.php?filtr=4&max=<?=$cenaMax?>&min=<?=$cenaMin?>">Filtrovat</a>
                    </div>
                </div>

                <div class="filtr-title">
                    <p>Řazení</p>
                </div>
                <div class="filtrace">
                    <a href="index.php?filtr=1">Nejdražší</a>
                    <a href="index.php?filtr=2">Nejlevnější</a>
                    <a href="index.php?filtr=3">A-Z</a>
                    <a href="index.php?filtr=5">Z-A</a>
                </div>
            </div>
            </div>
            <div class="productSection">
                <div class="productList">
                        <?php 
                            include_once "class/Product.php";
                            include_once "db/ProductDB.php";

                            $db = new ProductDB();

                            if(isset($_GET["filtr"])){
                                
                                if($_GET["filtr"] == 4){

                                    if(isset($_GET["min"]) && isset($_GET["max"])){

                                        if($_GET["min"] == null || $_GET["max"] == null){
                                            $products = $db->getProducts();
                                        }
                                        else{
                                            $products = $db->getProductsByPrice($_GET["filtr"], $_GET["min"], $_GET["max"]);
                                        }
                                    }
                                    else{
                                        $products = $db->getProducts();
                                    }
                                }
                                else{
                                    $products = $db->getProductsByPrice($_GET["filtr"]);
                                }
                            }
                            else{       
                                if(isset($_GET["search"])){
                                    $products = $db->getProductSearch($_GET["search"]);
                                }
                                else{
                                    $products = $db->getProducts();
                                }
                            }
                            foreach($products as $p){
                                $cena = $db->getPrice($p->id);
                                $c = number_format($cena->price, 0, ',', ' ');
                                $p->vypis($c);
                            }
                        ?>
                                      
                </div>
            </div>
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
    <script>
        
    </script>
    <script src="script/index.js"></script>
</body>
</html>

