<?php
session_start();

if(!isset($_REQUEST['provider_session_id'])) {
    die();
}

if(!isset($_SESSION["overeni"])){
    header("Location:index.php");
    exit();
}

    require_once "class/Order.php";
    require_once "db/OrderDB.php";
    require_once "class/Product.php";
    require_once "db/ProductDB.php";

    $odb = new OrderDB();
    $pdb = new ProductDB();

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
    $order->setOrder($_SESSION["userId"], 2, $_SESSION["delivery"], $_SESSION["payment"], date('Y/m/d H:i:s'), $kvantita, $celkCena, $_SESSION["lastId"], null);

    $orderId = $odb->insertOrder($order);
        foreach ($cart as $id) {
            $p = $pdb->getProduct($id);
            $price = $pdb->getPrice($p->id);
            $odb->insertProduct($p->id, $orderId, $price->price, $_SESSION["qty"][$id]);
        }
        $_SESSION["orderId"] = $orderId;

require_once __DIR__.'/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use Dompdf\Dompdf;

$dompdf = new Dompdf([
    "chroot" => __DIR__
]);

$dompdf->setPaper("A4", "portrait");

ob_start();                // Začne ukládat výstup do bufferu
include "pdfTemplate.php"; // Spustí soubor a zpracuje PHP kód
$html = ob_get_clean();

// TODO include php template

$dompdf->loadHtml($html);

$dompdf->render();

$pdf = $dompdf->output();

$mail = new PhpMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = "smtp.seznam.cz";
    $mail->SMTPAuth = true;
    $mail->Username = "elektroshopik1@seznam.cz";
    $mail->Password = "xHeslo123";
    $mail->Port = 465;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->CharSet = "UTF-8";

    $mail->setFrom("elektroshopik1@seznam.cz", "Elektroshop");
    $mail->addAddress($_SESSION["email"]);
    $mail->Subject = "Objdenávka č.".$_SESSION["orderId"];
    $mail->Body = "Objednávka je na cestě";
    $mail->SMTPDebug = 0;

    $mail->addStringAttachment($pdf, "faktura.pdf", "base64", "application/pdf");

    $mail->send();
    echo "email odeslán";
} catch (Exception $e) {
    echo $e;
}

        $_SESSION["cart"] = [];
        $_SESSION["qty"] = [];
        $_SESSION["success"] = $orderId;
        
        unset($_SESSION["payment"]);
        unset($_SESSION["delivery"]);
        unset($_SESSION["lastId"]);
        unset($_SESSION["overeni"]);

        header("Location:https://kubistma21.mp.spse-net.cz/index.php");
