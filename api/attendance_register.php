<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/AsistenciaModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Método no permitido'], 405);
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) {
    json_response(['ok' => false, 'message' => 'JSON inválido'], 400);
}

$qr = trim((string)($payload['qr'] ?? ''));
if ($qr === '') {
    json_response(['ok' => false, 'message' => 'QR vacío'], 400);
}

$device = request_ip() . ' | ' . user_agent();

try {
    $res = AsistenciaModel::registerFromQr($qr, $device);
    if (!$res['ok']) {
        json_response($res, 400);
    }
    json_response($res, 200);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Error interno: ' . $e->getMessage()], 500);
}

