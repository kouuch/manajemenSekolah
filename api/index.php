<?php
/**
 * API Router
 * Simple REST-like router for AJAX operations
 * 
 * Usage:
 * GET    /api/siswa         -> SiswaController@index
 * GET    /api/siswa/123     -> SiswaController@show(123)
 * POST   /api/siswa         -> SiswaController@store
 * PUT    /api/siswa/123     -> SiswaController@update(123)
 * DELETE /api/siswa/123     -> SiswaController@destroy(123)
 */

// Enable CORS for development
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, X-CSRF-TOKEN');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Parse the request
$method = $_SERVER['REQUEST_METHOD'];

// Check for method override (for FormData with file uploads that can only use POST)
if ($method === 'POST') {
    $override = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? null;
    if ($override && in_array(strtoupper($override), ['PUT', 'PATCH', 'DELETE'])) {
        $method = strtoupper($override);
    }
}

$requestUri = $_SERVER['REQUEST_URI'];

// Extract path after /api/
$basePath = '/manajemenSekolah/api';
$path = parse_url($requestUri, PHP_URL_PATH);
$path = str_replace($basePath, '', $path);
$path = trim($path, '/');

// Split path into segments
$segments = $path ? explode('/', $path) : [];

// First segment is the resource
$resource = $segments[0] ?? '';

// Second segment is the ID or action
$id = $segments[1] ?? null;

// Third segment could be a specific action
$action = $segments[2] ?? null;

// Map resources to controllers
$controllerMap = [
    'siswa' => 'SiswaController',
    'guru' => 'GuruController',
    'kelas' => 'KelasController',
    'mapel' => 'MapelController',
    'jam-pelajaran' => 'JamPelajaranController',
    'jadwal' => 'JadwalController',
    'absensi' => 'AbsensiController',
    'poin' => 'PoinController',
    'laporan' => 'LaporanController'
];

// Check if resource exists
if (!isset($controllerMap[$resource])) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Resource not found']);
    exit;
}

// Load controller
$controllerClass = $controllerMap[$resource];
require_once __DIR__ . "/../controllers/{$controllerClass}.php";
$controller = new $controllerClass();

// Determine action based on method and path
try {
    // Special actions (e.g., /api/siswa/stats, /api/poin/prestasi)
    if ($id && !is_numeric($id)) {
        $specialAction = $id;
        
        // Check if method exists
        if (method_exists($controller, $specialAction)) {
            $controller->$specialAction();
            exit;
        }
    }
    
    // Standard RESTful actions
    switch ($method) {
        case 'GET':
            if ($id && is_numeric($id)) {
                // GET /api/resource/{id}
                $controller->show((int)$id);
            } else {
                // GET /api/resource
                $controller->index();
            }
            break;
            
        case 'POST':
            // POST /api/resource
            $controller->store();
            break;
            
        case 'PUT':
        case 'PATCH':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID required for update']);
                exit;
            }
            $controller->update((int)$id);
            break;
            
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID required for delete']);
                exit;
            }
            $controller->destroy((int)$id);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
