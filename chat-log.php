<?php
/**
 * Chatbot history collector — receives one question + answer at a time from
 * assets/js/chat-logger.js. Viewer: admin/chat-history.php.
 */
require_once __DIR__ . '/db-config.php';
require_once __DIR__ . '/chat-log-lib.php';

const CHAT_LOG_MAX_TURNS_PER_CONVERSATION = 200;
const CHAT_LOG_MAX_TURNS_PER_MINUTE       = 120;

header('Cache-Control: no-store');

function chat_log_end(int $status = 204): void
{
    http_response_code($status);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    chat_log_end(405);
}

$origin = parse_url((string)($_SERVER['HTTP_ORIGIN'] ?? ''));
$originHost = ($origin['host'] ?? '') . (isset($origin['port']) ? ':' . $origin['port'] : '');
if ($originHost === '' || strcasecmp($originHost, (string)($_SERVER['HTTP_HOST'] ?? '')) !== 0) {
    chat_log_end(403);
}

$data = json_decode((string)file_get_contents('php://input', false, null, 0, 131072), true);
if (!is_array($data)) {
    chat_log_end(400);
}

$text = function (string $key, int $max) use ($data): string {
    $value = $data[$key] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max, 'UTF-8') : '';
};

$turnUid        = $text('turn_uid', 32);
$conversationId = $text('conversation_id', 200);
$question       = $text('question', 4000);
$answer         = $text('answer', 15000);
$status         = $text('status', 10);
$page           = $text('page', 255);

if (!preg_match('/^[a-f0-9]{32}$/', $turnUid) || $conversationId === '' || $question === ''
    || !in_array($status, ['ok', 'partial', 'error'], true)) {
    chat_log_end(400);
}
if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $conversationId)) {
    $conversationId = md5($conversationId);
}
if (strpos($page, '/') !== 0) {
    $page = '';
}

$isAdmin = 0;
if (isset($_COOKIE[session_name()]) && preg_match('/^[A-Za-z0-9,-]{1,128}$/', (string)$_COOKIE[session_name()])) {
    session_start(['read_and_close' => true]);
    $isAdmin = !empty($_SESSION['admin_logged_in']) ? 1 : 0;
}

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
    chat_log_prepare($conn);

    // This URL is public, so cap how fast it can fill the table.
    $stmt = $conn->prepare("SELECT
        (SELECT COUNT(*) FROM chat_turns WHERE conversation_id = ?) AS in_conversation,
        (SELECT COUNT(*) FROM chat_turns WHERE created_at > NOW() - INTERVAL 1 MINUTE) AS in_minute");
    $stmt->bind_param('s', $conversationId);
    $stmt->execute();
    $usage = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($usage['in_conversation'] >= CHAT_LOG_MAX_TURNS_PER_CONVERSATION || $usage['in_minute'] >= CHAT_LOG_MAX_TURNS_PER_MINUTE) {
        chat_log_end(429);
    }

    // A partial answer may be completed later; a finished one is never overwritten.
    // status must stay last: the other columns test its old value.
    $stmt = $conn->prepare("INSERT INTO chat_turns
        (turn_uid, conversation_id, question, answer, status, page, is_admin, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
            conversation_id = IF(status = 'partial', VALUES(conversation_id), conversation_id),
            answer          = IF(status = 'partial', VALUES(answer), answer),
            status          = IF(status = 'partial', VALUES(status), status)");
    $stmt->bind_param('ssssssi', $turnUid, $conversationId, $question, $answer, $status, $page, $isAdmin);
    $stmt->execute();
    $stmt->close();
    chat_log_end();
} catch (mysqli_sql_exception $e) {
    error_log('chat-log DB error: ' . $e->getMessage());
    chat_log_end(500);
}
