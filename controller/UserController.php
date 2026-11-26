<?php

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function registerForm(): void
    {
        $pageTitle = 'Criar Conta | StreetArt Shop';
        require_once ROOT_PATH . '/view/user/register.php';
    }

    public function loginForm(): void
    {
        $pageTitle = 'Entrar | StreetArt Shop';
        require_once ROOT_PATH . '/view/user/login.php';
    }

    public function recoveryForm(): void
    {
        $pageTitle = 'Recuperar Senha | StreetArt Shop';
        require_once ROOT_PATH . '/view/user/recovery.php';
    }

    public function resetForm(): void
    {
        $token = $_GET['token'] ?? '';
        $pageTitle = 'Redefinir Senha | StreetArt Shop';
        require_once ROOT_PATH . '/view/user/reset.php';
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
            exit;
        }

        $dto = UserDTO::fromRequest($_POST);
        $confirmPassword = $_POST['userPasswordConfirm'] ?? '';

        if (strlen($dto->userName) < 3) {
            $_SESSION['flash_error'] = 'O nome deve ter pelo menos 3 caracteres';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
            exit;
        }

        if (!filter_var($dto->userEmail, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Informe um endereço de e-mail válido';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
            exit;
        }

        if (strlen($dto->userPassword) < 6 || $dto->userPassword !== $confirmPassword) {
            $_SESSION['flash_error'] = 'A senha deve ter no mínimo 6 caracteres e coincidir com a confirmação';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
            exit;
        }

        if ($dto->userAcceptTerms !== 1) {
            $_SESSION['flash_error'] = 'Você deve aceitar os Termos de Serviço e Política de Plágio (LGPD)';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
            exit;
        }

        if ($this->userModel->findByEmail($dto->userEmail)) {
            $_SESSION['flash_error'] = 'Este e-mail já está cadastrado';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
            exit;
        }

        if (!empty($_FILES['userAvatar']['name'])) {
            $uploadResult = $this->handleAvatarUpload($_FILES['userAvatar']);
            if ($uploadResult['error']) {
                $_SESSION['flash_error'] = $uploadResult['error'];
                header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
                exit;
            }
            $dto->userAvatar = $uploadResult['path'];
        }

        if ($this->userModel->create($dto)) {
            Logger::log('user', 'register', "Novo usuário cadastrado: {$dto->userEmail}");
            $_SESSION['flash_success'] = 'Conta criada com sucesso! Faça seu login';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
        } else {
            $_SESSION['flash_error'] = 'Erro ao salvar cadastro.';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=registerForm');
        }
        
        exit;
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
            exit;
        }

        $email    = trim(strtolower($_POST['userEmail'] ?? ''));
        $password = $_POST['userPassword'] ?? '';

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user->userPassword)) {
            Logger::log('user', 'login', "Falha de autenticação para: {$email}");
            $_SESSION['flash_error'] = 'E-mail ou senha inválidos';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['userId']     = $user->userId;
        $_SESSION['userName']   = $user->userName;
        $_SESSION['userEmail']  = $user->userEmail;
        $_SESSION['userAvatar'] = $user->userAvatar;
        $_SESSION['userRole']   = $user->userRole->value;

        Logger::log('user', 'login', "Login realizado com sucesso (Role: {$user->userRole->value})");
        $_SESSION['flash_success'] = "Bem-vindo de volta, {$user->userName}!";
        header('Location: ' . BASE_URL . '/index.php?module=product&action=list');
        exit;
    }

    public function sendRecovery(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=user&action=recoveryForm');
            exit;
        }

        $email = trim(strtolower($_POST['userEmail'] ?? ''));
        $user  = $this->userModel->findByEmail($email);

        if ($user) {
            $token     = bin2hex(random_bytes(16));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $this->userModel->saveRecoveryToken($email, $token, $expiresAt);
            $resetLink = BASE_URL . "/index.php?module=user&action=resetForm&token={$token}";
            $subject   = 'Recuperacao de Senha - StreetArt Shop';
            $body      = "Ola, {$user->userName}!\n\n"
                       . "Recebemos uma solicitacao para redefinir sua senha na StreetArt Shop.\n"
                       . "Acesse o link abaixo (valido por 1 hora) para criar uma nova senha:\n\n"
                       . "{$resetLink}\n\n"
                       . "Se voce nao solicitou esta alteracao, ignore este e-mail.";
            $headers   = "From: noreply@streetart.com\r\nContent-Type: text/plain; charset=UTF-8";
            $sent = @mail($email, $subject, $body, $headers);
            Logger::log('user', 'sendRecovery', "Token gerado para {$email} | mail()=" . ($sent ? 'OK' : 'FAIL'));
        } else {
            Logger::log('user', 'sendRecovery_unknown', "Solicitacao para e-mail nao cadastrado: {$email}");
        }
        
        $_SESSION['flash_success'] = 'Se o e-mail informado estiver cadastrado, você receberá as instruções de recuperação em sua caixa de entrada.';
        header('Location: ' . BASE_URL . '/index.php?module=user&action=recoveryForm');
        exit;
    }

    public function resetPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
            exit;
        }

        $token = trim($_POST['token'] ?? '');
        $newPassword = $_POST['userPassword'] ?? '';

        if (strlen($newPassword) < 6) {
            $_SESSION['flash_error'] = 'A nova senha deve ter no mínimo 6 caracteres';
            header('Location: ' . BASE_URL . "/index.php?module=user&action=resetForm&token=" . urlencode($token));
            exit;
        }

        if ($this->userModel->resetPasswordByToken($token, $newPassword)) {
            Logger::log('user', 'resetPassword', 'Senha redefinida via token com sucesso');
            $_SESSION['flash_success'] = 'Senha atualizada com sucesso! Faça login';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
        } else {
            $_SESSION['flash_error'] = 'Token inválido ou expirado';
            header('Location: ' . BASE_URL . '/index.php?module=user&action=recoveryForm');
        }
        exit;
    }

    public function logout(): void
    {
        Logger::log('user', 'logout', 'Sessão encerrada pelo usuário');
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?module=user&action=loginForm');
        exit;
    }

    private function handleAvatarUpload(array $file): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Falha no envio da imagem de perfil.', 'path' => ''];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ['error' => 'A foto de perfil deve ter no máximo 2MB.', 'path' => ''];
        }

        $allowedMimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);

        if (!isset($allowedMimes[$mime])) {
            return ['error' => 'Formato inválido. Envie JPG, PNG ou WEBP.', 'path' => ''];
        }

        $uploadDir = ROOT_PATH . '/uploads/avatars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid('avatar_', true) . '.' . $allowedMimes[$mime];
        $destPath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['error' => 'Não foi possível gravar o arquivo no servidor.', 'path' => ''];
        }

        return ['error' => null, 'path' => 'uploads/avatars/' . $fileName];
    }
}