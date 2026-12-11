<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (str_rpos($uri, '/api/productos') !== false || $uri === '/api/productos') {
    $db_password = trim(file_get_contents('/run/secrets/db_password'));
    try {
        $pdo = new PDO('mysql:host=db_mysql;dbname=daw_tienda', 'usuario_daw', $db_password);
        $stmt = $pdo->query('SELECT * FROM productos');
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['status' => 'online', 'service' => 'Backend Laravel API 8.3']);
