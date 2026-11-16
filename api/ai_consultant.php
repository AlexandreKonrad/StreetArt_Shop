<?php

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/Database.php';
require_once ROOT_PATH . '/tools/Logger.php';
require_once ROOT_PATH . '/model/Model.php';
require_once ROOT_PATH . '/tools/dto/TagDTO.php';
require_once ROOT_PATH . '/tools/dto/ProductDTO.php';
require_once ROOT_PATH . '/model/TagModel.php';
require_once ROOT_PATH . '/model/ProductModel.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['userId'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Faça login para consultar o especialista IA']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método HTTP inválido. Use POST']);
    exit;
}

$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$prompt = trim($body['prompt'] ?? '');

if (strlen($prompt) < 3) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Digite uma dúvida com pelo menos 3 caracteres']);
    exit;
}

$apiKey = trim(defined('LLM_API_KEY') ? LLM_API_KEY : '');

if ($apiKey === '' || $apiKey === 'SUA_CHAVE_AQUI') {
    Logger::log('api/ai_consultant', 'config_error', 'LLM_API_KEY não configurada no arquivo .env');
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Chave LLM_API_KEY não configurada no arquivo .env do servidor'
    ]);
    exit;
}

Logger::log('api/ai_consultant', 'ask', "Pergunta: " . substr($prompt, 0, 80));

$productModel = new ProductModel();
$products     = $productModel->findAll();
$catalogLines = [];
foreach ($products as $p) {
    $catalogLines[] = sprintf(
        "- %s (%s | %s): R$ %s (Estoque: %d un.) — %s",
        $p->productName,
        $p->brandName,
        $p->categoryName,
        number_format($p->productPrice, 2, ',', '.'),
        $p->productStock,
        $p->productDescription
    );
}
$catalogContext = implode("\n", $catalogLines);

$systemInstruction = "Você é o Consultor Técnico Especialista em Arte Urbana da loja StreetArt Shop. "
    . "Responda sempre em português do Brasil, de forma direta, técnica e prestativa. "
    . "IMPORTANTE: Responda apenas em texto puro, sem formatação Markdown, nunca utilize asteriscos (**) e nunca utilize hashtags (#). "
    . "Baseie suas recomendações nos produtos reais disponíveis em nosso catálogo atual abaixo, citando nomes e preços:\n"
    . $catalogContext;

$verifySsl    = (defined('APP_ENV') && APP_ENV === 'production');
$providerName = 'Google Gemini 2.5';
$endpoint     = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . urlencode($apiKey);

$payload = json_encode([
    'system_instruction' => [
        'parts' => [['text' => $systemInstruction]],
    ],
    'contents' => [
        [
            'role'  => 'user',
            'parts' => [['text' => $prompt]],
        ],
    ],
    'generationConfig' => [
        'temperature'     => 0.7,
        'maxOutputTokens' => 800,
    ],
]);

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_TIMEOUT        => 25,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => $verifySsl,
    CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);

if ($response === false || $curlErr !== '') {
    Logger::log('api/ai_consultant', 'curl_error', "Falha cURL: {$curlErr}");
    http_response_code(502);
    echo json_encode([
        'status'  => 'error',
        'message' => "Falha de comunicação cURL com o servidor de IA: {$curlErr}",
    ]);
    exit;
}

$data = json_decode($response, true);

if ($httpCode !== 200) {
    $apiErrorMsg = $data['error']['message'] ?? "HTTP Status {$httpCode}";
    Logger::log('api/ai_consultant', 'api_error', "HTTP {$httpCode}: {$apiErrorMsg}");
    http_response_code(502);
    echo json_encode([
        'status'  => 'error',
        'message' => "Erro retornado pela API do Gemini ({$httpCode}): {$apiErrorMsg}",
    ]);
    exit;
}

$reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

if (!$reply) {
    Logger::log('api/ai_consultant', 'parse_error', 'Resposta JSON inesperada da LLM');
    http_response_code(502);
    echo json_encode([
        'status'  => 'error',
        'message' => 'A API do Gemini respondeu, mas não retornou texto válido',
    ]);
    exit;
}

$reply = trim(str_replace(['**', '###', '##'], '', $reply));

Logger::log('api/ai_consultant', 'llm_ok', "Resposta gerada com sucesso via {$providerName}");

echo json_encode([
    'status' => 'success',
    'source' => $providerName,
    'reply'  => $reply,
]);