<?php

class ProductController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private BrandModel $brandModel;
    private TagModel $tagModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->brandModel    = new BrandModel();
        $this->tagModel      = new TagModel();
    }

    private function requireAdmin(): void
    {
        if (UserRole::fromString($_SESSION['userRole'] ?? null) !== UserRole::ADMIN) {
            Logger::log('product', 'access_denied', 'Tentativa de acesso restrito sem permissão ADMIN');
            $_SESSION['flash_error'] = 'Acesso restrito a administradores';
            header('Location: ' . BASE_URL . '/index.php?module=product&action=list');
            exit;
        }
    }

    public function list(): void
    {
        $categoryId = !empty($_GET['categoryId']) ? (int)$_GET['categoryId'] : null;
        $brandId    = !empty($_GET['brandId']) ? (int)$_GET['brandId'] : null;

        $products   = $this->productModel->findAll($categoryId, $brandId);
        $categories = $this->categoryModel->findAll();
        $brands     = $this->brandModel->findAll();

        $pageTitle = 'Catálogo de Arte Urbana, Sprays & Prints | StreetArt Shop';
        require_once ROOT_PATH . '/view/product/list.php';
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);

        if (!$product) {
            Logger::log('product', 'detail_404', "Produto ID #{$id} não encontrado");
            http_response_code(404);
            $_SESSION['flash_error'] = 'Produto não encontrado no acervo';
            header('Location: ' . BASE_URL . '/index.php?module=product&action=list');
            exit;
        }

        $pageTitle       = "{$product->productName} — {$product->brandName} | StreetArt Shop";
        $pageDescription = $product->productDescription;
        $pageImage       = BASE_URL . '/' . $product->productImage;

        require_once ROOT_PATH . '/view/product/detail.php';
    }

    public function manage(): void
    {
        $this->requireAdmin();

        $products   = $this->productModel->findAll();
        $categories = $this->categoryModel->findAll();
        $brands     = $this->brandModel->findAll();
        $tags       = $this->tagModel->findAll();

        $editingProduct = null;
        if (!empty($_GET['editId'])) {
            $editingProduct = $this->productModel->findById((int)$_GET['editId']);
        }

        $pageTitle = 'Gerenciar Produtos | StreetArt Shop';
        require_once ROOT_PATH . '/view/product/manage.php';
    }

    public function save(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=product&action=manage');
            exit;
        }

        $dto = ProductDTO::fromRequest($_POST);

        if (strlen($dto->productName) < 3 || $dto->categoryId <= 0 || $dto->brandId <= 0 || $dto->productPrice <= 0) {
            $_SESSION['flash_error'] = 'Preencha nome, categoria, artista/marca e preço válido';
            header('Location: ' . BASE_URL . '/index.php?module=product&action=manage');
            exit;
        }

        if ($dto->productId) {
            $existing = $this->productModel->findById($dto->productId);
            if ($existing) {
                $dto->productImage = $existing->productImage;
            }
        }

        if (!empty($_FILES['productImage']['name'])) {
            $upload = $this->handleProductImageUpload($_FILES['productImage']);
            if ($upload['error']) {
                $_SESSION['flash_error'] = $upload['error'];
                header('Location: ' . BASE_URL . '/index.php?module=product&action=manage');
                exit;
            }
            $dto->productImage = $upload['path'];
        }

        if ($this->productModel->save($dto)) {
            Logger::log('product', 'save', "Produto salvo: {$dto->productName}");
            $_SESSION['flash_success'] = 'Produto e tags associados com sucesso!';
        } else {
            $_SESSION['flash_error'] = 'Erro ao salvar o produto';
        }

        header('Location: ' . BASE_URL . '/index.php?module=product&action=manage');
        exit;
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->productModel->delete($id);
            Logger::log('product', 'delete', "Produto ID #{$id} removido");
            $_SESSION['flash_success'] = 'Produto excluído com sucesso!';
        }

        header('Location: ' . BASE_URL . '/index.php?module=product&action=manage');
        exit;
    }

    private function handleProductImageUpload(array $file): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Falha no upload da imagem do produto.', 'path' => ''];
        }

        if ($file['size'] > 3 * 1024 * 1024) {
            return ['error' => 'A imagem do produto deve ter no máximo 3MB.', 'path' => ''];
        }

        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);

        if (!isset($allowedMimes[$mime])) {
            return ['error' => 'Formato inválido. Use JPG, PNG ou WEBP.', 'path' => ''];
        }

        $uploadDir = ROOT_PATH . '/uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid('prod_', true) . '.' . $allowedMimes[$mime];
        $destPath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['error' => 'Erro ao mover arquivo para uploads/products/.', 'path' => ''];
        }

        return ['error' => null, 'path' => 'uploads/products/' . $fileName];
    }
}