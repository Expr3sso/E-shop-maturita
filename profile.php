<?php
session_start();
if (!isset($_SESSION["userId"])) {
    header("Location: index.php");
}

if ($_SESSION["role"] == 1) {
    header("Location:banned.php");
}

include_once "class/Address.php";
include_once "db/AddressDB.php";
include_once "class/User.php";
include_once "db/UserDB.php";

$addressDb = new AddressDB();
$db = new UserDB();

if (isset($_POST["submitEditDelivery"])) {
    $address = new Address();
    $overeni = $address->setAddress($_SESSION["userId"], $_POST["country"], $_POST["street"], $_POST["postCode"], $_POST["city"], null);
    if ($addressDb->getAddress($_SESSION["userId"]) == null) {
        $addressDb->insertAddress($address);
    }
    if (!is_numeric($overeni)) {
        if($addressDb->editAddress($_POST["country"], $_POST["street"], $_POST["postCode"], $_POST["city"], $_SESSION["userId"])){
            $_SESSION["zprava2"] = "Adresa byla změnena";
        }
        header("Location:profile.php");
    }
    else{
        switch ($overeni) {
            case 1:
                $_SESSION["zprava"] = "Zadal/a jste špatný formát státu";
                break;
            case 2:
                $_SESSION["zprava"] = "Zadal/a jste špatný formát ulice";
                break;
            case 3:
                $_SESSION["zprava"] = "Zadal/a jste špatný formát PSČ";
            break;
            case 4:
                $_SESSION["zprava"] = "Zadal/a jste špatný formát města";
                break;            
            default:

                break;
        }
    }
}

$user = $db->getUser($_SESSION["userId"]);

if (isset($_POST["submitEdit"])) {
    $user = new User();
    $overeni = $user->editUser($_SESSION["userId"], $_POST["firstName"], $_POST["lastName"], $_POST["email"], $_POST["phoneNumber"], $_SESSION["role"]);
    if (!is_numeric($overeni)) {
        if(strlen($_POST["firstName"]) > 49 || strlen($_POST["lastName"]) > 49){
            header("Location:profile.php");
        }
        if($db->editUser($user)){
            $_SESSION["firstName"] = $user->firstName;
            $_SESSION["lastName"] = $user->lastName;
            $_SESSION["email"] = $user->email;
            $_SESSION["zprava2"] = "Údaje byly upraveny";
            header("Location:profile.php");
        }
        else{
            $_SESSION["zprava"] = "E-mail nebo telefonní číslo již existuje";
        }
    }
    else{  
        switch ($overeni) {
            case 1:
                $_SESSION["zprava"] = "Zadal/a jste špatné jméno";
                break;
            case 2:
                $_SESSION["zprava"] = "Zadal/a jste špatné příjmení";
                break;
            case 3:
                $_SESSION["zprava"] = "Zadal/a jste špatný e-mail";
            break;
            case 4:
                $_SESSION["zprava"] = "Zadal/a jste špatné telefonní číslo";
                break;            
            default:

                break;
        }
    }
}

include_once "class/User.php";
include_once "db/UserDB.php";
$db = new UserDB();

if (isset($_POST["submit4"])) {
    if (!is_numeric($db->verifyUser($_SESSION["email"], $_POST["password"]))) {
        $regexp = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/";
        if (preg_match($regexp, $_POST["password2"])) {
            if ($_POST["password2"] == $_POST["password3"]) {
                $db->editPassword($_SESSION["email"], $_POST["password2"]);
                $_SESSION["zprava2"] = "Heslo bylo změneno";
                header("Location:profile.php");
            } else {
                $_SESSION["zprava"] = "Hesla se neshodují";
            }
        } else {
            $_SESSION["zprava"] = "Nové heslo nesplňuje požadavky. Min. 8 znaků (1 velké a malé písmeno, 1 číslice)";
        }
    }
    else{
        $_SESSION["zprava"] = "Zadal/a jste špatné staré heslo";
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

</head>

<body id="body">
    <header id="header">
        <div class="header">
            <div class="header-top">
                <div class="main-title">
                    <a href="index.php"><img src="images/Logo.png" alt="">
                        <h1>Elektro E-shop</h1>
                    </a>
                </div>
                <div class="header-items">
                    <div class="searchBar">
                        <input type="text" placeholder="Hledat produkt">
                        <img id="searchImg" onclick="search()" src="images/lupa.svg" alt="Vyhledat">
                    </div>
                    <div class="header-end">
                        <div class="account">

                            <?php

                            if (isset($_SESSION["userId"])) {
                                echo "<a class='profileAhref' href='profile.php'><img href='profile.php' src='images/user-pikto.svg' alt='user piktogram'> {$_SESSION['firstName']}</a>";
                            } else {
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
                                                    if ($amount > 9) {
                                                        echo "9+";
                                                    } else {
                                                        echo $amount;
                                                    }
                                                    ?></div>
                            <a class="cartAhref" href="cart.php"><img src="images/kosik-pikto.svg" alt="piktogram košíku"> Košík</a>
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
                            <a class="atop" href="categorySelectedIndex.php?cat=<?= $cp->id ?>"><?= $cp->name ?></a>
                            <ul class="submenu">
                                <?php
                                include_once "class/Category.php";
                                include_once "db/CategoryDB.php";

                                $catDB = new CategoryDB();

                                $catChildren = $catDB->getCategoriesChildren($cp->id);

                                foreach ($catChildren as $cc) { ?>
                                    <li>
                                        <a class="abot" href="categorySelectedIndex.php?cat=<?= $cc->id ?>"><?= $cc->name ?></a>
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
    include_once "class/Address.php";
    include_once "db/AddressDB.php";

    $db = new UserDB();
    $rolesDb = new RolesDb();
    $addressDb = new AddressDB();

    $role = $rolesDb->getRole($_SESSION["role"]);
    $user = $db->getUser($_SESSION["userId"]);
    $address = $addressDb->getAddress($_SESSION["userId"]);
    ?>
    <main id="main">
        <div class="main-content" style="height: auto; display:flex; flex-direction:column;">
            <div class="profileTitle">
                <p class="profileLogTitle">Přihlášen jako <strong><?= $_SESSION["firstName"]; ?> <?= $_SESSION["lastName"]; ?></strong><br> <?= $role->name; ?></p>
                <p class="profileLogout"><a id="objbtn" class="upravitBtn" href="showOrders.php">Zobrazit objednávky</a><a href="logout.php">Odhlásit se</a></p>
            </div>
            <div class="chybzprava">
                <?php if (isset($_SESSION["zprava"])) {
                        echo "<p style='text-align: center; color:red; font-size: 1.1em;'>".$_SESSION["zprava"]."</p>";
                        unset($_SESSION["zprava"]);
                    }
                    else if(isset($_SESSION["zprava2"])){
                        echo "<p style='text-align: center; color:#34cf26; font-size: 1.1em;'>".$_SESSION["zprava2"]."</p>";
                        if(isset($_SESSION["test"])){
                            unset($_SESSION["test"]);
                            unset($_SESSION["zprava2"]);
                        }
                        else{
                            $_SESSION["test"] = "Test";
                        }
                        //unset($_SESSION["zprava2"]);
                    } ?>
            </div>
            <section class="profileSection">
                <article>
                    <h3>Kontaktní údaje</h3>
                    <form id="editProfile" method="post">
                        <div class="divRow">
                            <div class="divColumn">
                                <p>Jméno</p> <input type="text" name="firstName" value="<?= $user->firstName ?>" required>
                                <p>Příjmení</p> <input type="text" name="lastName" value="<?= $user->lastName ?>" required>
                                <p>E-mail</p> <input type="text" name="email" value="<?= $user->email ?>" required>
                                <p>Telefon</p> <input type="number" name="phoneNumber" value="<?= $user->phoneNumber ?>">
                            </div>
                        </div>
                        <button id="editProfBt" class="upravitBtn" type="submit" name="submitEdit">Upravit informace</button>
                    </form>

                    <div id="profileInfo">
                        <div class="divRow">
                            <div class="divColumn">
                                <p>Jméno: <?= $user->firstName ?></p>
                                <p>Příjmení: <?= $user->lastName ?></p>
                                <p>E-mail: <?= $user->email ?></p>
                                <p>Telefon: <?= $user->phoneNumber ?></p>
                            </div>
                        </div>
                    </div>
                    <button class="upravitBtn" id="editProfileBtn">Upravit</button>
                </article>

                <article>
                    <h3>Fakturační údaje</h3>
                    <form id="editDelivery" method="post">
                        <div class="divRow">
                            <div class="divColumn">
                                <p>Země</p> <input type="text" name="country" value="<?php if ($address != null && $address->country != null) {
                                                                                            echo $address->country;
                                                                                        } ?>">
                                <p>Ulice</p> <input type="text" name="street" value="<?php if ($address != null && $address->street != null) {
                                                                                            echo $address->street;
                                                                                        } ?>">
                                <p>PSČ</p> <input type="text" name="postCode" value="<?php if ($address != null && $address->post_code != null) {
                                                                                            echo $address->post_code;
                                                                                        } ?>">
                                <p>Město</p> <input type="text" name="city" value="<?php if ($address != null && $address->city != null) {
                                                                                        echo $address->city;
                                                                                    } ?>">
                            </div>
                        </div>
                        <button id="editProfBt" class="upravitBtn" type="submit" name="submitEditDelivery">Upravit informace</button>
                    </form>

                    <div id="deliveryInfo">
                        <div class="divRow">
                            <div class="divColumn">
                                <p>Země: <?php if ($address != null) {
                                                echo $address->country;
                                            } ?></p>
                                <p>Ulice: <?php if ($address != null) {
                                                echo $address->street;
                                            } ?></p>
                                <p>PSČ: <?php if ($address != null) {
                                            echo $address->post_code;
                                        } ?></p>
                                <p>Město: <?php if ($address != null) {
                                                echo $address->city;
                                            } ?></p>
                            </div>
                        </div>
                    </div>
                    <button class="upravitBtn" id="editDeliveryBtn">Upravit</button>
                </article>

                <article class="changpass">
                    <h3>Změna hesla</h3>
                    <form id="changePassword" method="post">
                        <label for="password">Staré heslo <strong>*</strong></label><br>
                        <input type="password" name="password" required><br>
                        <label for="password2">Nové heslo <strong>*</strong></label><br>
                        <input type="password" name="password2" required><br>
                        <label for="password3">Ověření nového hesla <strong>*</strong></label><br>
                        <input type="password" name="password3" required><br>

                        <button type="submit" name="submit4" class="upravitBtn">Potvrdit</button>
                    </form>
                    <button id="changePassBtn" class="upravitBtn">Změnit heslo</button>
                </article>

                <?php
                if ($role->permissions >= 2) {
                    echo "<article class='adminOdkazy'><h3>Administrace</h3>";
                    if ($role->permissions >= 2) {
                        echo "<a class='adminOdkaz' href='categoriesAdmin.php'>Administrace kategorií</a>";
                        echo "<a class='adminOdkaz' href='productsAdmin.php'>Administrace produktů</a>";
                    }
                    if ($role->permissions >= 3) {
                        echo "<a class='adminOdkaz' href='ordersAdmin.php'>Administrace objednávek</a>";
                        echo "<a class='adminOdkaz' href='usersAdmin.php'>Administrace uživatelů</a>";
                    }
                    echo "</article>";
                }
                ?>

            </section>
        </div>

    </main>
    <footer style="margin-top:20px">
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
                <article><img src="images/phone.svg" alt="">
                    <p>+420 123 456 789</p>
                </article>
                <article><img src="images/email.svg" alt="">
                    <p>expr3ss1@seznam.cz</p>
                </article>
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
    <script src="script/profileJs.js"></script>
</body>

</html>