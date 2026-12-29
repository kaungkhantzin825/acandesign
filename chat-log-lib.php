<?php
/**
 * Chatbot history — table definition shared by chat-log.php (collector) and
 * admin/chat-history.php (viewer). One row = one visitor question + AI answer.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; }

function chat_log_prepare(mysqli $conn): void
{
    // Japan has no DST, so a fixed offset works without MySQL's time-zone tables.
    $conn->query("SET time_zone = '+09:00'");
    $conn->query("CREATE TABLE IF NOT EXISTS chat_turns (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        turn_uid CHAR(32) NOT NULL,                -- browser-made id, lets a partial answer be completed later
        conversation_id VARCHAR(64) NOT NULL,      -- id issued by the chatbot backend
        question TEXT NOT NULL,
        answer MEDIUMTEXT NOT NULL,
        status VARCHAR(10) NOT NULL DEFAULT 'ok',  -- ok | partial (visitor left early) | error
        page VARCHAR(255) NOT NULL DEFAULT '',     -- path only, never the query string
        is_admin TINYINT(1) NOT NULL DEFAULT 0,    -- 1 = browser was logged in to the admin panel
        created_at DATETIME NOT NULL,
        UNIQUE KEY uq_turn_uid (turn_uid),
        KEY idx_conversation (conversation_id, id),
        KEY idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}
