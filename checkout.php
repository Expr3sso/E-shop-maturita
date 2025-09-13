<?php
    session_start();
    require_once 'config.php';
    require_once "stripe-php-10.3.0/init.php";
    include_once "class/Product.php";
    include_once "db/ProductDB.php";
    
    $cart = $_SESSION["cart"];
    
    if(!$cart || !isset($_SESSION["overeni"])){
        header("Location:index.php");
        exit();
    }
    
    $stripe = new \Stripe\StripeClient(STRIPE_SECRET_KEY);
    
    $db = new ProductDB();   
    
    $lineItems = [];

    foreach($_SESSION["cart"] as $id){
        $p = $db->getProduct($id);
        $price = $db->getPrice($p->id);
        $cena = $price->price * $_SESSION["qty"][$id];
    
        $lineItems[] = [  // Přidání každého produktu do pole
            'price_data' => [
                'currency' => 'czk',
                'product_data' => [
                    'name' => $p->name,
                ],
                'unit_amount' => $price->price * 100,  // Převod na centy
                'tax_behavior' => 'exclusive'
            ],
            'quantity' => $_SESSION['qty'][$id],
        ];
    }
    // Create Stripe checkout session
    $checkoutSession = $stripe->checkout->sessions->create([
        'line_items' => $lineItems,
        'mode' => 'payment',
        'success_url' => 'https://kubistma21.mp.spse-net.cz/checkout_success.php?provider_session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'https://kubistma21.mp.spse-net.cz/cart.php?provider_session_id={CHECKOUT_SESSION_ID}'
    ]);

    header('Content-Type: application/json');
    header("HTTP/1.1 303 See Other");
    header("Location: " . $checkoutSession->url);
    exit;
