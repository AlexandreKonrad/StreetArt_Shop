<?php

class AppController
{
    private CartModel $cartModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
    }

    public function workspace(): void
    {
        if (empty($_SESSION['userId'])) {
            Logger::log('app', 'workspace_guest', 'Visitante redirecionado ao login antes de acessar o carrinho');
            $_SESSION['flash_error'] = 'Faça login na sua conta para acessar o Carrinho e o Consultor IA';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
            exit;
        }

        $userId = (int)$_SESSION['userId'];

        if (!empty($_GET['addProductId'])) {
            $productId = (int)$_GET['addProductId'];
            $this->cartModel->addOrIncrement($userId, $productId, 1);
            Logger::log('cart', 'add_from_detail', "Produto ID #{$productId} adicionado ao carrinho via detalhe");
            $_SESSION['flash_success'] = 'Produto adicionado ao seu carrinho!';
            header('Location: ' . BASE_URL . '/index.php?module=app&action=workspace#/cart');
            exit;
        }

        $pageTitle = 'Carrinho de Compras & Consultor IA | StreetArt Shop';
        require_once ROOT_PATH . '/view/app/workspace.php';
    }
}