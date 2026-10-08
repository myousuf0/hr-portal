<?php
/**
 * api/index.php
 * Lightweight RESTful API layer for future mobile apps.
 * Bearer-token auth (reuses user remember_token as an API token for simplicity),
 * JSON in/out. To extend, add routes below.
 *
 * Response envelope: { "ok": bool, "data": ..., "error": ... }
 */
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap_api.php';

use App\Core\Session;

header('Content-Type: application/json');

// ---- Authenticate via Bearer token ----
function api_user(): ?array
{
    $headers = getallheaders();
    $auth = $headers['Authorization'] ?? '';
    if (!preg_match('/Bearer\s+([A-Za-z0-9]+)/', $auth, $m)) {
        return null;
    }
    $hashed = hash('sha256', $m[1]);
    $s = db()->prepare('SELECT * FROM users WHERE remember_token = ? LIMIT 1');
    $s->execute([$hashed]);
    $u = $s->fetch();
    if ($u) { unset($u['password'], $u['remember_token']); }
    return $u ?: null;
}

$user = api_user();
if (!$user) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized. Provide a valid Bearer token.']); exit;
}

$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/');
$seg = array_values(array_filter(explode('/', $path)));
// drop leading "api"
while ($seg && strtolower($seg[0]) === 'api') { array_shift($seg); }
$resource = $seg[0] ?? 'me';
$action = $seg[1] ?? null;
$id = $seg[2] ?? null;

$json = json_decode(file_get_contents('php://input'), true) ?? [];

function respond(array $payload): void { echo json_encode(['ok' => true, 'data' => $payload]); exit; }

switch ($resource) {
    case 'me':
        respond($user);
        break;

    case 'birthdays':
        $data = \App\Models\Birthday::today();
        respond($data);
        break;

    case 'leaves':
        if (strtolower($method = ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'POST') {
            $from = $json['from'] ?? null; $to = $json['to'] ?? null; $type = $json['type'] ?? null;
            if (!in_array($type, ['sick','annual','casual'], true) || !$from || !$to) {
                http_response_code(422); echo json_encode(['ok'=>false,'error'=>'type, from, to required']); exit;
            }
            $days = \App\Models\Leave::calcDays($from, $to);
            if ($days > \App\Models\Leave::remaining($user['id'], $type)) {
                http_response_code(422); echo json_encode(['ok'=>false,'error'=>'Insufficient balance']); exit;
            }
            $id = \App\Models\Leave::create($user['id'], ['type'=>$type,'from_date'=>$from,'to_date'=>$to,'days'=>$days,'reason'=>$json['reason'] ?? null]);
            respond(['id' => $id]);
        }
        respond(\App\Models\Leave::forUser($user['id']));
        break;

    case 'balance':
        respond(\App\Models\Leave::balance($user['id']));
        break;

    case 'attendance':
        if (strtolower($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $action === 'checkin') {
            \App\Models\Attendance::checkIn($user['id'], $_SERVER['REMOTE_ADDR'] ?? '');
            respond(['checked_in' => true]);
        }
        respond(\App\Models\Attendance::month($user['id'], (int)date('n'), (int)date('Y')));
        break;

    case 'announcements':
        respond(\App\Models\Announcement::visibleFor($user['role']));
        break;

    case 'notifications':
        respond(\App\Models\Notification::forUser($user['id']));
        break;

    default:
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Unknown resource: ' . $resource]); exit;
}