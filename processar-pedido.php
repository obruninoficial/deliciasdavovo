<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

// Ler dados JSON da requisição
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validar dados recebidos
if (!$data || !isset($data['items']) || !isset($data['total'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Dados inválidos']);
    exit;
}

// Processar pedido
$pedido = [
    'id' => uniqid('pedido_'),
    'items' => $data['items'],
    'total' => $data['total'],
    'timestamp' => $data['timestamp'] ?? date('c'),
    'status' => 'recebido'
];

// Salvar pedido em arquivo (em produção, usar banco de dados)
$arquivo_pedidos = 'pedidos.json';
$pedidos_existentes = [];

if (file_exists($arquivo_pedidos)) {
    $conteudo = file_get_contents($arquivo_pedidos);
    $pedidos_existentes = json_decode($conteudo, true) ?: [];
}

$pedidos_existentes[] = $pedido;

// Salvar no arquivo
if (file_put_contents($arquivo_pedidos, json_encode($pedidos_existentes, JSON_PRETTY_PRINT))) {
    // Enviar email de notificação (simulado)
    enviarNotificacaoEmail($pedido);
    
    // Retornar resposta de sucesso
    echo json_encode([
        'success' => true,
        'pedido_id' => $pedido['id'],
        'message' => 'Pedido recebido com sucesso!'
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao salvar pedido']);
}

function enviarNotificacaoEmail($pedido) {
    // Simular envio de email
    // Em produção, usar PHPMailer ou similar
    
    $assunto = "Novo pedido - Delícias da Vovó - ID: " . $pedido['id'];
    $corpo = "Novo pedido recebido!\n\n";
    $corpo .= "ID do Pedido: " . $pedido['id'] . "\n";
    $corpo .= "Data/Hora: " . $pedido['timestamp'] . "\n";
    $corpo .= "Total: R$ " . number_format($pedido['total'], 2, ',', '.') . "\n\n";
    $corpo .= "Itens:\n";
    
    foreach ($pedido['items'] as $item) {
        $corpo .= "- " . $item['name'] . " (Qtd: " . $item['quantity'] . ") - R$ " . 
                  number_format($item['price'] * $item['quantity'], 2, ',', '.') . "\n";
    }
    
    // Log do email (em produção, remover ou usar sistema de log adequado)
    error_log("EMAIL SIMULADO:\nPara: admin@deliciasdavovo.com\nAssunto: $assunto\nCorpo:\n$corpo");
    
    return true;
}

// Função para listar pedidos (adicional)
if (isset($_GET['action']) && $_GET['action'] === 'listar') {
    $arquivo_pedidos = 'pedidos.json';
    if (file_exists($arquivo_pedidos)) {
        $pedidos = json_decode(file_get_contents($arquivo_pedidos), true);
        echo json_encode($pedidos);
    } else {
        echo json_encode([]);
    }
    exit;
}
?>