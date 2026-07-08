<?php
// Called via fetch() from shekout.php when the user clicks "Complete Order".
// Persists the order + its line items to MySQL using PDO prepared statements.

session_start();
header("Content-Type: application/json");
require("config.php");

// Must be logged in (either via login.php or auto-login after signIN.php)
if(!isset($_SESSION["id"])){
    http_response_code(401);
    echo json_encode(["success"=>false, "message"=>"You must be logged in to place an order."]);
    exit();
}

// Read the JSON body sent by the front-end
$data = json_decode(file_get_contents("php://input"), true);

if(!$data || !isset($data["items"]) || !is_array($data["items"]) || count($data["items"]) === 0){
    http_response_code(400);
    echo json_encode(["success"=>false, "message"=>"Cart is empty."]);
    exit();
}

$userId = $_SESSION["id"];
$items = $data["items"];

// Recompute the total on the server instead of trusting the client
$total = 0;
foreach($items as $item){
    $price = isset($item["price"]) ? (float)$item["price"] : 0;
    $qty = isset($item["quantity"]) ? (int)$item["quantity"] : 0;
    if($price <= 0 || $qty <= 0){
        http_response_code(400);
        echo json_encode(["success"=>false, "message"=>"Invalid item in cart."]);
        exit();
    }
    $total += $price * $qty;
}

try{
    $conn->beginTransaction();

    $orderSql = "INSERT INTO orders(user_id, total, status) VALUES(:user_id, :total, 'paid')";
    $orderStmt = $conn->prepare($orderSql);
    $orderStmt->execute([
        ":user_id" => $userId,
        ":total" => $total
    ]);

    $orderId = $conn->lastInsertId();

    $itemSql = "INSERT INTO order_items(order_id, product_id, product_name, league, price, quantity)
                VALUES(:order_id, :product_id, :product_name, :league, :price, :quantity)";
    $itemStmt = $conn->prepare($itemSql);

    foreach($items as $item){
        $itemStmt->execute([
            ":order_id" => $orderId,
            ":product_id" => (int)$item["id"],
            ":product_name" => $item["name"] ?? ("Jersey #" . $item["id"]),
            ":league" => $item["league"] ?? null,
            ":price" => (float)$item["price"],
            ":quantity" => (int)$item["quantity"]
        ]);
    }

    $conn->commit();

    echo json_encode([
        "success" => true,
        "order_id" => $orderId,
        "total" => $total
    ]);

}catch(PDOException $e){
    $conn->rollBack();
    http_response_code(500);
    echo json_encode(["success"=>false, "message"=>"Failed to save order. Please try again."]);
}
