<?php 
    session_start();

    if(isset($_SESSION["role"])){
        if($_SESSION["role"] == 1){
            header("Location:banned.php");
        }
    } 

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = array();
    }


    include_once "class/Product.php";
    include_once "db/ProductDB.php";

    $productDb = new ProductDB();
    
    if($productDb->getProduct($_GET["product"]) == null){
        header("Location:index.php");
    }

    include_once "class/Rating.php";
    include_once "db/RatingDB.php";
    if(isset($_POST["odeslatkoment"])){
        if(strlen($_POST["comment"]) > 254){
            $string = "productInfo.php?product=".$_GET['product'];
            header("Location:$string");
        }
        $ratingDB = new RatingDB();
        $rating = new Rating();
        $date = date('Y/m/d H:i:s');
        $overeni = $rating->setRating((int) $_POST["hvezdy"], $_GET["product"], $_SESSION["userId"], $date, null, $_POST["comment"]);
        if($overeni == true){
            $overeni2 = $ratingDB->insertRating($rating);
        }

        if($overeni == true){
            $lokace = "productInfo.php?product=".$_GET['product'];
            header("Location:$lokace");
        }
        else{
            echo "něco nevyšlo";
        }
    }

    if(isset($_POST["editKoment"])){
        $ratingDB = new RatingDB();
        $rating = new Rating();
        $date = date('Y/m/d H:i:s');
        $rating->setRating((int) $_POST["hvezd"], $_GET["product"], $_SESSION["userId"], $date, $_POST["idkom"], $_POST["komentar"]);
        $overeni = $ratingDB->updateRating($rating);

        if($overeni == true){
            $lokace = "productInfo.php?product=".$_GET['product'];
            header("Location:$lokace");
        }
        else{
            echo "něco nevyšlo";
        }
    }

    if(isset($_POST["smazatKoment"])){
        $ratingDB = new RatingDB();

        $overeni = $ratingDB->removeRating($_POST["idComment"]);

        if($overeni == true){
            $lokace = "productInfo.php?product=".$_GET['product'];
            header("Location:$lokace");
        }
        else{
            echo "něco nevyšlo";
        }
    }

    if(isset($_POST["pridat"])){
        if(isset($_SESSION["role"])){
            if($_SESSION["role"] > 2){
                header("Location:banned.php");
                $i = $_POST["idProd"];
                $qty = $_SESSION["qty"][$i] + 1;
                $_SESSION["amounts"][$i] = $amounts[$i] * $qty;
                $_SESSION["cart"][$i] = $i;
                $_SESSION["qty"][$i] = $qty;

                header('location: cart.php');
            }
        }else{
            header("Location:index.php");
        }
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
    <link rel="stylesheet" href="styles/product.css">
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
    <?php 
    include_once "class/User.php";
    include_once "db/UserDB.php";
    include_once "class/Roles.php";
    include_once "db/RolesDb.php";
    include_once "class/Product.php";
    include_once "db/ProductDB.php";
    
    $db = new UserDB();
    $rolesDb = new RolesDb();
    $productDb = new ProductDB();

    if(isset($_SESSION["role"])){
        $role = $rolesDb->getRole($_SESSION["role"]);
        $user = $db->getUser($_SESSION["userId"]);
    }
    

    $prod = $productDb->getProduct($_GET["product"]);
    $price = $productDb->getPrice($prod->id);
    $c = number_format($price->price, 0, ',', ' ');
    ?>
    <main id="main">
        <div class="main-content" style="height: auto; display:flex; flex-direction:column;">
            <div class="prodInfoDiv">
                <section class="prodImage">
                    <div class="pImage">
                        <img src="<?="productImg/".$prod->image?>" alt="Image of product">
                    </div>
                </section>
                <section class="prodInfo">
                    <div class="prodInfoText">
                        <h2><?=$prod->name?></h2>
                        <?=$prod->title?>
                    </div>
                    <div class='product-buy'>
                    <div class='product-price'>
                            <strong><?=$c?> Kč</strong>
                        </div>
                        <form method="post">
                            <input type="hidden" name="idProd" value="<?=$prod->id?>">
                            <button type="submit" name="pridat" class='cart-button'><i class="fa fa-shopping-cart" style="font-size:24px; margin-left:-5px; margin-right:5px;"></i> Vložit do košíku</button>
                        </form>                
                    </div>
                </section>
            </div>
            <div class="hodnoceniDiv">
                <div class="komentareDiv">
                    <?php
                        include_once "class/Rating.php";
                        include_once "db/RatingDB.php";
                        include_once "class/User.php";
                        include_once "db/UserDB.php";

                        $ratingDB = new RatingDB();
                        $userDB = new UserDB();

                        
                        $ratings = $ratingDB->getRatings($prod->id);
                        foreach($ratings as $r){
                            $user = $userDB->getUser($r->user_id);
                            
                            if($r->stars == 0){$text = "";};
                            if($r->stars == 1){$text = "one";};
                            if($r->stars == 2){$text = "two";};
                            if($r->stars == 3){$text = "three";};
                            if($r->stars == 4){$text = "four";};
                            if($r->stars == 5){$text = "five";};
                            if(isset($_SESSION["userId"]) && isset($_SESSION["role"]) && ($r->user_id == $_SESSION["userId"] || $_SESSION["role"] > 3)){
                                if(isset($_POST["smazat"]) && $_POST["idComment"] == $r->id){
                                    echo "<div class='komentar'>
                                    <h2>$user->firstName</h2>
                                    <p>$r->comment</p>";
                                    for($i = 0; $i < 5; $i++){
                                        if($i < $r->stars){
                                            echo "<span class='star $text'>★</span>";
                                        }
                                        else{
                                            echo "<span class='star'>★</span>";
                                        }
                                    }
                                    echo "<form method='post'>
                                        <label for='smazat'>Opravdu si přeješ smazat tento komentář?</label>
                                        <input type='hidden' name='idComment' value=$r->id>
                                        <button type='submit' name='smazatKoment' class='upravitBtn'>Smazat</button>
                                    </form>";
                                echo "</div>"; 
                                }
                                else if(isset($_POST["editovat"]) && $_POST["idComment"] == $r->id){?>
                                    <div class="komentar">
                                        <h2><?=$user->firstName?></h2>
                                        <form method="post">
                                            <textarea name="komentar" type="text" rows="8" cols="43" style="resize: none;" required placeholder="Komentář"><?=$r->comment?></textarea><br>
                                            <div class="card">
                                                <br />
                                                <span onclick="gfg3(1)"
                                                    class="star3">★
                                                </span>
                                                <span onclick="gfg3(2)"
                                                    class="star3">★
                                                </span>
                                                <span onclick="gfg3(3)"
                                                    class="star3">★
                                                </span>
                                                <span onclick="gfg3(4)"
                                                    class="star3">★
                                                </span>
                                                <span onclick="gfg3(5)"
                                                    class="star3">★
                                                </span>
                                                
                                                <input type="hidden" name="hvezd" id="hvezdy" value=<?=$r->stars?>;>
                                                <input type="hidden" name="idkom" value="<?=$r->id?>">
                                            </div>
                                            <button type="submit" name="editKoment" class="upravitBtn">Dokončit editaci</button>
                                        </form>
                                    </div>
                                <?php   }
                                else{
                                echo "<div class='komentar'>
                                    <h2>$user->firstName</h2>
                                    <p>$r->comment</p>";
                                    for($i = 0; $i < 5; $i++){
                                        if($i < $r->stars){
                                            echo "<span class='star $text'>★</span>";
                                        }
                                        else{
                                            echo "<span class='star'>★</span>";
                                        }
                                    }
                                    echo "<div class='buttonsky'><form method='post'>
                                        <input type='hidden' name='idComment' value=$r->id>
                                        <button type='submit' name='editovat' class='upravitBtn'>Editovat</button>
                                    </form>";
                                    echo "<form method='post'>
                                        <input type='hidden' name='idComment' value=$r->id>
                                        <button type='submit' name='smazat' class='upravitBtn'>Smazat</button>
                                    </form></div>";
                                echo "</div>";  
                                }                 
                            }

                            else{
                                echo "<div class='komentar'>
                                    <h2>$user->firstName</h2>
                                    <p>$r->comment</p>";
                                    for($i = 0; $i < 5; $i++){
                                        if($i < $r->stars){
                                            echo "<span class='star $text'>★</span>";
                                        }
                                        else{
                                            echo "<span class='star'>★</span>";
                                        }
                                    }
                                echo "</div>"; 
                            }
                        }
                    ?>
                </div>  
                <div class="hodnoceniForm">
                    <?php
                        if(isset($_SESSION["userId"])){

                    ?>
                    <form method="post">
                        <label for="popis"><strong>Ohodnoťte produkt</strong></label><br>
                        <textarea name="comment" type="text" rows="8" cols="43" style="resize: none;" required placeholder="Komentář"></textarea><br>
                        <div class="card">
                            <br />
                            <span onclick="gfg2(1)"
                                class="star2">★
                            </span>
                            <span onclick="gfg2(2)"
                                class="star2">★
                            </span>
                            <span onclick="gfg2(3)"
                                class="star2">★
                            </span>
                            <span onclick="gfg2(4)"
                                class="star2">★
                            </span>
                            <span onclick="gfg2(5)"
                                class="star2">★
                            </span>
                            <h3 id="output">
                                Rating is: 0/5
                            </h3>
                            <input type="hidden" name="hvezdy" id="hvezd" value=0;>
                        </div>
                        <button type="submit" name="odeslatkoment" class="upravitBtn">Odeslat</button>
                    </form>  
                    <?php  }
                        else{ ?>
                        <a style="font-size: 1.3em; margin-top:20px;" href="javascript:loginShow();"><strong>Pro ohodnocení produktu se přihlaště</strong></a>
                     <?php   }
                    ?>           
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
    
</body>
</html>
<script src="script/index.js"></script>
<script>
    const kom = document.querySelector(".komentar");
    kom.addEventListener("DOMContentLoaded", gfg3(<?=$r->stars?>))
</script>

