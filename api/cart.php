<?php

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/Database.php';
require_once ROOT_PATH . '/tools/Logger.php';
require_once ROOT_PATH . '/model/Model.php';
require_once ROOT_PATH . '/tools/dto/CartDTO.php';
require_once ROOT_PATH . '/model/CartModel.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['userId'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Usuário não autenticado']);
    exit;
}

$userId    = (int)$_SESSION['userId'];
$cartModel = new CartModel();
$method    = $_SERVER['REQUEST_METHOD'];
$rawInput  = file_get_contents('php://input');
$body      = json_decode($rawInput, true) ?? [];

switch ($method) {
    case 'GET':
        Logger::log('api/cart', 'GET', "Listando carrinho do User#{$userId}");
        $items = array_map(fn(CartDTO $dto) => $dto->toArray(), $cartModel->findByUser($userId));
        $total = array_reduce($items, fn(float $acc, array $item) => $acc + $item['subtotal'], 0.0);

        echo json_encode([
            'status' => 'success',
            'items'  => $items,
            'total'  => round($total, 2),
        ]);
        break;

    case 'POST':
        $operation = $body['operation'] ?? 'add';

        if ($operation === 'checkout') {
            $cartModel->clearCart($userId);
            Logger::log('api/cart', 'checkout', "Pedido finalizado pelo User#{$userId}");
            echo json_encode([
                'status'  => 'success',
                'message' => 'Pedido confirmado com sucesso! Seus materiais de arte urbana estão sendo preparados',
            ]);
            break;
        }

        if ($operation === 'updateQtd') {
            $cartId = (int)($body['cartId'] ?? 0);
            $qtd    = (int)($body['cartQtd'] ?? 1);
            $cartModel->updateQuantity($cartId, $userId, $qtd);
            Logger::log('api/cart', 'updateQtd', "CartItem #{$cartId} atualizado para qtd={$qtd}");
        } else {
            $productId = (int)($body['productId'] ?? 0);
            $qtd       = (int)($body['cartQtd'] ?? 1);
            if ($productId > 0) {
                $cartModel->addOrIncrement($userId, $productId, $qtd);
                Logger::log('api/cart', 'add', "Product #{$productId} adicionado via API");
            }
        }

        $items = array_map(fn(CartDTO $dto) => $dto->toArray(), $cartModel->findByUser($userId));
        $total = array_reduce($items, fn(float $acc, array $item) => $acc + $item['subtotal'], 0.0);

        echo json_encode([
            'status' => 'success',
            'items'  => $items,
            'total'  => round($total, 2),
        ]);
        break;

    case 'DELETE':
        $cartId = (int)($_GET['cartId'] ?? ($body['cartId'] ?? 0));
        if ($cartId > 0) {
            $cartModel->removeItem($cartId, $userId);
            Logger::log('api/cart', 'DELETE', "CartItem #{$cartId} removido do carrinho");
        }

        $items = array_map(fn(CartDTO $dto) => $dto->toArray(), $cartModel->findByUser($userId));
        $total = array_reduce($items, fn(float $acc, array $item) => $acc + $item['subtotal'], 0.0);

        echo json_encode([
            'status' => 'success',
            'items'  => $items,
            'total'  => round($total, 2),
        ]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método HTTP não permitido']);
        break;
}