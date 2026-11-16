<?php

class DomainController
{
    public function terms(): void
    {
        $pageTitle = 'Termos de Serviço, Política de Plágio & LGPD | StreetArt Shop';
        $pageDescription = 'Diretrizes de propriedade intelectual, direitos autorais de artistas urbanos e conformidade com a Lei Geral de Proteção de Dados.';
        require_once ROOT_PATH . '/view/domain/terms.php';
    }

    public function contact(): void
    {
        $pageTitle = 'Fale Conosco | StreetArt Shop';
        $pageDescription = 'Entre em contato com a curadoria da StreetArt Shop para dúvidas, parcerias artísticas ou suporte.';
        require_once ROOT_PATH . '/view/domain/contact.php';
    }

    public function sendContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=domain&action=contact');
            exit;
        }

        $name    = trim($_POST['contactName'] ?? '');
        $email   = trim($_POST['contactEmail'] ?? '');
        $subject = trim($_POST['contactSubject'] ?? '');
        $message = trim($_POST['contactMessage'] ?? '');

        if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10) {
            $_SESSION['flash_error'] = 'Preencha todos os campos corretamente (mensagem mínima de 10 caracteres)';
            header('Location: ' . BASE_URL . '/index.php?module=domain&action=contact');
            exit;
        }

        $to = 'contato@streetart.com';
        $mailSubject = "[Fale Conosco - StreetArt] {$subject}";
        $body = "Nome: {$name}\nE-mail: {$email}\n\nMensagem:\n{$message}";
        $headers = "From: noreply@streetart.com\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";

        $enviado = @mail($to, $mailSubject, $body, $headers);
        Logger::log('domain', 'sendContact', "Mensagem de {$email} | Assunto: {$subject} | mail()=" . ($enviado ? 'OK' : 'LOCAL_NO_SMTP'));

        $_SESSION['flash_success'] = 'Sua mensagem foi enviada com sucesso! Nossa equipe responderá em breve';
        header('Location: ' . BASE_URL . '/index.php?module=domain&action=contact');
        exit;
    }
}