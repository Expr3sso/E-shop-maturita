<?php 
    session_start();
    if(!isset($_SESSION["userId"])){header("Location: index.php");}
    if($_SESSION["role"] < 3){
        header("Location:profile.php");
    }

    if($_SESSION["role"] == 1){
        header("Location:banned.php");
    }

    if(!$_SESSION["cart"]){
        header("Location:cart.php");
    }

    require_once "class/Order.php";
    require_once "db/OrderDB.php";
    require_once "class/Product.php";
    require_once "db/ProductDB.php";
    require_once "class/Address.php";
    require_once "db/AddressDB.php";

    $odb = new OrderDB();
    $pdb = new ProductDB();
    $adb = new AddressDB();

    if(isset($_POST["dokoncit"])){
        $addressUser = $adb->getAddress($_SESSION["userId"]);
        $lastId = 0;
        $address = new Address();

        if($_POST["delivery"] == 3){
            if($_POST["country2"] == null || $_POST["street2"] == null || $_POST["post2"] == null || $_POST["city2"] == null){
                header("Location:finishOrder.php");
                exit();
            }else{
                $address->setAddress($_SESSION["userId"], $_POST["country2"], $_POST["street2"], $_POST["post2"], $_POST["city2"], null);
            }
        }
        else{
            $address->setAddress($_SESSION["userId"], $_POST["country"], $_POST["street"], $_POST["post"], $_POST["city"], null);
        }
        $lastId = $adb->insertAddress($address);


        if($lastId != false){

            $_SESSION["lastId"] = $lastId;
            $_SESSION["overeni"] = true;
            
            if($_POST["payment"] == 1){
                $_SESSION["payment"] = $_POST["payment"];
                $_SESSION["delivery"] = $_POST["delivery"];
                header("Location:checkout.php?");
                exit();
            }else{
                $cart = $_SESSION["cart"];
                $celkCena = 0;
                $kvantita = 0;
                foreach ($cart as $id) {
                    $p = $pdb->getProduct($id);
                    $price = $pdb->getPrice($p->id);
                    $cena = $price->price * $_SESSION["qty"][$id];
                    $celkCena += $cena;
                    $kvantita += $_SESSION["qty"][$id];
                }
                
                $order = new Order();
                $order->setOrder($_SESSION["userId"], 3, $_POST["delivery"], $_POST["payment"], date('Y/m/d H:i:s'), $kvantita, $celkCena, $lastId, null);
                $orderId = $odb->insertOrder($order);
                foreach ($cart as $id) {
                    $p = $pdb->getProduct($id);
                    $price = $pdb->getPrice($p->id);
                    $odb->insertProduct($p->id, $orderId, $price->price, $_SESSION["qty"][$id]);
                }
                
                $_SESSION["cart"] = [];
                $_SESSION["qty"] = [];
                $_SESSION["success"] = $orderId;
                unset($_SESSION["overeni"]);
                
                header("Location:index.php");
            }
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
    <link rel="stylesheet" href="styles/profile.css">
    <link rel="stylesheet" href="styles/cart.css">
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
            <section class="adminSection">
                <div class="completeOrder">
                    <?php
                        include_once "db/PaymentDB.php";
                        include_once "class/Payment.php";
                        include_once "db/DeliveryDB.php";
                        include_once "class/Delivery.php";
                        include_once "db/AddressDB.php";
                        include_once "class/Address.php";

                        $deliveryDB = new DeliveryDB();
                        $paymentDB = new PaymentDB();
                        $addressDB = new AddressDB();

                        $deliveries = $deliveryDB->getDeliveries();
                        $payments = $paymentDB->getPayments();
                        
                    ?>
                        <form class="finishO" action="" method="post">
                        <div class="delivery">
                            <h2>Doprava</h2>
                            <?php
                                $address = $addressDB->getAddress($user->id);

                                foreach ($deliveries as $d) {
                                    if($d->name != "Do ruky"){
                                        echo "<label class='selectionItem' for='delivery{$d->id}'>
                                        <input required class='deliveryRad' type='radio' name='delivery' value='{$d->id}' id='delivery{$d->id}'><p>$d->name</p>
                                        </label>";
                                        echo "<input class='addressInput' type='text' name='country' readonly
                                        value='Česká Republika' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='Země'>";
                                        echo "<input class='addressInput' type='text' name='city' readonly
                                        value='Pardubice' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='Město'>";
                                        echo "<input class='addressInput' type='text' name='street' readonly
                                        value='Karla IV' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='Ulice'>";
                                        echo "<input class='addressInput' type='text' name='post' readonly
                                        value='53002' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='PSČ'>";
                                    }
                                    else if($address != null){
                                        echo "<label class='selectionItem' for='delivery{$d->id}'>
                                        <input required class='deliveryRad' type='radio' name='delivery' value='{$d->id}' id='delivery{$d->id}'><p>$d->name</p>
                                        </label>";
                                        echo "<input class='addressInput' type='text' name='country2' 
                                        value='$address->country' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='Země'>";
                                        echo "<input class='addressInput' type='text' name='city2' 
                                        value='$address->city' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='Město'>";
                                        echo "<input class='addressInput' type='text' name='street2' 
                                        value='$address->street' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='Ulice'>";
                                        echo "<input class='addressInput' type='text' name='post2' 
                                        value='$address->post_code' data-id='{$d->id}' style='display: none; margin-bottom:0.5rem;' placeholder='PSČ'>";
                                    }
                                }
                            ?>
                            
                        </div>
                        <div class="payment">
                            <h2>Platba</h2>   
                            <?php
                                foreach ($payments as $p) {
                                    echo "<label class='selectionItem' for='payment{$p->id}'>
                                        <input required class='payRad' type='radio' name='payment' value='{$p->id}' id='payment{$p->id}'><p>$p->name</p>
                                    </label>";
                                }
                            ?>
                        </div>

                        <button name="dokoncit" style="text-align: center; font-size:1.15em; width: 250px; margin-bottom: 2rem; margin-top:1rem;" type="submit" id="dokoncitBtn" class="upravitBtn">Dokončit objednávku</button>
                        </form>
                </div>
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
    <script>

    /*const completeBtn = document.querySelector(".upravitBtn");

    completeBtn.addEventListener("click", function() {
        let selectedDelivery = document.querySelector('input[name="delivery"]:checked');
        let selectedPayment = document.querySelector('input[name="payment"]:checked');
        let delivery = selectedDelivery.value;
        let payment = selectedPayment.value;

        fetch("async_form.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "delivery=" + delivery + "&payment=" + payment
        })
    })*/

    document.addEventListener("DOMContentLoaded", function () {
            const radios = document.querySelectorAll(".deliveryRad");
        
            radios.forEach(radio => {
                radio.addEventListener("change", function () {
                    // Skryje všechny textové inputy
                    document.querySelectorAll(".addressInput").forEach(input => {
                        input.style.display = "none";
                    });
        
                    // Najde odpovídající textový input podle data atributu
                    let textInput = document.querySelectorAll(`.addressInput[data-id='${this.value}']`);
                    if (textInput) {
                        textInput.forEach(element => {
                            element.style.display = "block"; // Zobrazí odpovídající input
                        });
                    }
                });
            });
        });

    document.addEventListener("DOMContentLoaded", function () {
    // Získáme všechny radio buttony pro dopravu a platbu
    let deliveryRadios = document.querySelectorAll('.deliveryRad');
    let paymentRadios = document.querySelectorAll('.payRad');

    function handleSelection(radios) {
        radios.forEach(radio => {
            radio.addEventListener("change", function () {
                // Odstraníme aktivní třídu ze všech selectionItem
                radios.forEach(r => r.parentElement.classList.remove("active"));

                // Přidáme aktivní třídu na rodičovský .selectionItem zaškrtnutého inputu
                this.parentElement.classList.add("active");
            });
        });
    }

    

    // Použijeme funkci pro obě skupiny radio buttonů
    handleSelection(deliveryRadios);
    handleSelection(paymentRadios);
    });
    </script>
    <script src="script/index.js"></script>
</body>
</html>

