 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Objednávka č. 69420</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 0.65em;
        }
        .top {
            position: relative;
            height: 30px;
        }
        .main {
            width: 100%;
            display: flex;
            flex-direction: column;
        }
        .dodavatel {
            position: relative;
        }
        p {
            margin: 0;
        }
        .between {
            position: relative;
            margin-bottom: 10px;
        }
        .eshop {
            border: black 1px solid;
            padding: 15px;
            width: 335px;
        }
        .rel {
            position: relative;
        }
        .var {
            padding: 15px;
            flex: 1;
        }
        .right {
            border: black 1px solid;
            display: flex;
            flex-direction: column;
            width: 335px;
            height: 371.5px;
        }
        .prijemce {
            flex: 2;
            padding: 15px;
            border: black 2px solid;
        }
        .adresa {
            padding: 15px;
            flex: 3;
        }
        table {
            border: black 1px solid;
            border-collapse: collapse;
            padding: 5px;
            position: absolute;
            top: 397.5px;
            width: 713px;
            left: -5px;
        }
        tfoot th {
            font-size: 1em;
        }
        .centerAlign {
            text-align: center;
            padding: 5px;
        }
        .leftAlign {
            text-align: left;
            padding: 5px;
        }
        .rightAlign {
            text-align: right;
            padding: 5px;
        }
        tfoot {
            border-top: black 1px solid;
        }
        .leftAbs {
            position: absolute;
            left: 0;
            margin: 0;
        }
        .rightAbs {
            position: absolute;
            right: 0;
            margin: 0;    
        }
        .line {
            height: 1px;
            width: 702.5px;
            position: absolute;
            border-bottom: black 1px solid;
            top: 428.5px;
        }
        .linever {
            height: 25px;
            width: 702px;
            position: absolute;
            border-right: black 1px solid;
            top: 430px;
        }
        @page {
            size: 210mm 297mm;
        }
    </style>
</head>
<body>
    <?php
        require_once "class/Order.php";
        require_once "db/OrderDB.php";
        require_once "class/User.php";
        require_once "db/UserDB.php";
        require_once "class/Product.php";
        require_once "db/ProductDB.php";

        $odb = new OrderDB();
        $pdb = new ProductDB();

        $order = $odb->getOrder($_SESSION["orderId"]);
    ?>
    <div class="top">
        <h3 class="leftAbs">Elektroshop</h3>
        <h3 class="rightAbs">Faktura - daňový doklad č. 69420</h3>
    </div>
    <div class="line"></div>
    <div class="linever"></div>
    <div class="main">
        <div class="rel">
            <div class="eshop leftAbs">
                <div class="dodavatel">
                    <p>Dodavatel:</p>
                    <strong>Elektroshop.sro</strong>
                    <br>
                    <strong>Karla IV. 13</strong>
                    <br>
                    <strong>530 02 Pardubice I</strong>
                    <br>
                </div>
                <br>
                <div class="info">
                    <p>IČ: 12345678</p>
                    <p>DIČ: CZ12345678</p>
                    <p>Telefon: 123456789</p>
                    <p>E-mail: email</p>
                    <p>elektroshop1@seznam.cz</p>
                </div>
                <br>
                <div class="banka">
                    <div class="between">
                        <p class="leftAbs">Číslo účtu:</p>
                        <strong class="rightAbs">111-1234567890/0800</strong>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">IBAN:</p>
                        <strong class="rightAbs">CZ8250513326589973862257</strong>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">BIC (SWIFT):</p>
                        <strong class="rightAbs">RQCRJMX2NIB</strong>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">Forma úhrady:</p>
                        <p class="rightAbs">Kartou</p>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">Datum vystavení:</p>
                        <p class="rightAbs"><?= $order->date ?></p>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">Datum splatnosti:</p>
                        <p class="rightAbs"><?= $order->date ?></p>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">Datum zdanitelného plnění:</p>
                        <p class="rightAbs"><?= $order->date ?></p>
                    </div>
                </div>
            </div>
            <div class="rightAbs right">
                <div class="var">
                    <div class="between">
                        <p class="leftAbs">Variabilní symbol:</p>
                        <p class="rightAbs">0170318</p>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">Konstantní symbol:</p>
                        <p class="rightAbs">4</p>
                    </div>
                    <br>
                    <div class="between">
                        <p class="leftAbs">Objednávka č.: <?= $order->id ?></p>
                        <p class="rightAbs">Ze dne: <?= $order->date ?></p>
                    </div>
                </div>
                <div class="prijemce">
                    <p>Příjemce:</p>
                    <strong><?= $_SESSION["firstName"] ?> <?= $_SESSION["lastName"] ?></strong>
                    <br>
                    <strong>Filcíkova 572</strong>
                    <br>
                    <strong>53851 Chrast</strong>
                    <p>Email: <?= $_SESSION["email"] ?></p>
                    <p>Telefon: 123456789</p>
                </div>
                <div class="adresa">
                    <p>Doručovací adresa:</p>
                </div>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="leftAlign">Číslo Dodávky</th>
                    <th class="leftAlign">Množství</th>
                    <th class="rightAlign"></th>
                    <th class="rightAlign"></th>
                    <th class="centerAlign"></th>
                    <th class="rightAlign">Cena za kus</th>
                    <th class="rightAlign">Celková cena</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="leftAlign">Položky objednávky:</td>
                </tr>
                <?php 
                    $celkovaCena = 0;
                    $products = $odb->getProducts($order->id);
                    foreach ($products as $p) {
                        $kvantita = $odb->getQuantity($order->id, $p->id);
                        $price = $pdb->getPrice($p->id);
                        $celkCena = $kvantita * $price->price;
                        $celkovaCena += $celkCena;
                ?>
                <tr>
                    <td class="leftAlign"><?=$p->name?></td>
                    <td class="leftAlign"><?=$kvantita?>ks</td>
                    <td class="rightAlign"></td>
                    <td class="rightAlign"></td>
                    <td class="centerAlign"></td>
                    <td class="rightAlign"><?=$price->price?> Kč</td>
                    <td class="rightAlign"><?=$celkCena?> Kč</td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td class="leftAlign">Shrnutí</td>
                    <td></td>
                    <td></td>
                    <td class="rightAlign"></td>
                    <td></td>
                    <td class="rightAlign"></td>
                    <td class="rightAlign"><?=$celkovaCena?> Kč</td>
                </tr>
                <tr>
                    <th class="leftAlign">K ZAPLACENÍ</th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th class="rightAlign"><?=$celkovaCena?> Kč</th>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>