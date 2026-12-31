<?php
/**
 * Chatbot history: list of conversations, one conversation in full (?id=…),
 * CSV export (?export=1). Rows are written by ../chat-log.php.
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../chat-log-lib.php';
chat_log_prepare($conn);

if (empty($_SESSION['chat_csrf'])) {
    $_SESSION['chat_csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['chat_csrf'];

function chat_query(mysqli $conn, string $sql, array $params = []): mysqli_result
{
    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Forbidden');
    }
    $ids = isset($_POST['delete_one']) ? [$_POST['delete_one']] : ($_POST['ids'] ?? []);
    $ids = array_values(array_filter((array)$ids, 'is_string'));
    if ($ids) {
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("DELETE FROM chat_turns WHERE conversation_id IN ($marks)");
        $stmt->bind_param(str_repeat('s', count($ids)), ...$ids);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: chat-history.php' . ($ids ? '?msg=deleted' : ''));
    exit;
}

$param = function (string $key): string {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';
};
$dateParam = function (string $key) use ($param): string {
    $value = $param($key);
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $value : '';
};

$search = $param('q');
$from   = $dateParam('from');
$to     = $dateParam('to');
$id     = $param('id');

$conditions = [];
$params = [];
if ($search !== '') {
    $conditions[] = '(question LIKE ? OR answer LIKE ?)';
    $term = '%' . addcslashes($search, '\\%_') . '%';
    array_push($params, $term, $term);
}
if ($from !== '') {
    $conditions[] = 'created_at >= ?';
    $params[] = $from . ' 00:00:00';
}
if ($to !== '') {
    $conditions[] = 'created_at <= ?';
    $params[] = $to . ' 23:59:59';
}
$where  = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
$filter = array_filter(['q' => $search, 'from' => $from, 'to' => $to], 'strlen');

// ── CSV: every message of every matching conversation ──
if (isset($_GET['export'])) {
    // A cell starting with = + - @ would run as a formula in Excel, and the text comes from visitors.
    $cell = function (string $value): string {
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    };
    $rows = chat_query($conn, "SELECT * FROM chat_turns
        WHERE conversation_id IN (SELECT conversation_id FROM chat_turns $where)
        ORDER BY conversation_id, id", $params);

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="chat-history_' . date('Y-m-d') . '.csv"');
    $fp = fopen('php://output', 'w');
    fwrite($fp, "\xEF\xBB\xBF");
    fputcsv($fp, [t('chat.col.id'), t('chat.col.date'), t('chat.col.page'), t('chat.visitor'), t('chat.ai'), t('chat.col.status'), t('chat.admin')]);
    while ($row = $rows->fetch_assoc()) {
        fputcsv($fp, [
            $cell($row['conversation_id']), $row['created_at'], $cell($row['page']), $cell($row['question']), $cell($row['answer']),
            t('chat.status.' . $row['status']), $row['is_admin'] ? '1' : '',
        ]);
    }
    fclose($fp);
    exit;
}

$turns = [];
if ($id !== '') {
    $turns = chat_query($conn, 'SELECT * FROM chat_turns WHERE conversation_id = ? ORDER BY id', [$id])->fetch_all(MYSQLI_ASSOC);
    if (!$turns) {
        header('Location: chat-history.php');
        exit;
    }
} else {
    $perPage = 20;
    $total = (int)chat_query($conn, "SELECT COUNT(DISTINCT conversation_id) AS n FROM chat_turns $where", $params)->fetch_assoc()['n'];
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min($totalPages, max(1, (int)$param('page')));
    $offset = ($page - 1) * $perPage;

    $conversations = chat_query($conn, "SELECT g.*, f.question AS first_question, f.page
        FROM (
            SELECT conversation_id, MIN(id) AS first_id, MAX(id) AS last_id, MIN(created_at) AS started_at,
                   COUNT(*) + SUM(answer <> '') AS messages, MAX(is_admin) AS is_admin
            FROM chat_turns
            WHERE conversation_id IN (SELECT conversation_id FROM chat_turns $where)
            GROUP BY conversation_id
        ) g
        JOIN chat_turns f ON f.id = g.first_id
        ORDER BY g.last_id DESC LIMIT $perPage OFFSET $offset", $params)->fetch_all(MYSQLI_ASSOC);

    $stats = $conn->query("SELECT COUNT(DISTINCT conversation_id) AS conversations, COUNT(*) AS questions,
            COUNT(DISTINCT CASE WHEN created_at >= DATE_FORMAT(NOW(), '%Y-%m-01') THEN conversation_id END) AS this_month
        FROM chat_turns WHERE is_admin = 0")->fetch_assoc();
}

$pageTitle    = $id !== '' ? t('chat.detail') : t('chat.title');
$pageSubtitle = $id !== '' ? '' : t('chat.subtitle');
require __DIR__ . '/partials/header.php';
?>

        <?php if ($param('msg') === 'deleted'): ?>
          <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert" aria-label="<?= te('common.close') ?>">&times;</button>
            <i class="icon fas fa-check"></i><?= te('common.deleted') ?>
          </div>
        <?php endif; ?>

<?php if ($id !== ''): ?>
        <!-- One conversation -->
        <div class="card card-primary card-outline">
          <div class="card-header">
            <a href="chat-history.php<?= $filter ? '?' . htmlspecialchars(http_build_query($filter)) : '' ?>" class="btn btn-sm btn-default"><i class="fas fa-arrow-left"></i> <?= te('chat.back') ?></a>
            <?php if (max(array_column($turns, 'is_admin'))): ?><span class="badge badge-secondary ml-2"><?= te('chat.admin') ?></span><?php endif; ?>
            <form method="POST" class="float-right">
              <input type="hidden" name="csrf" value="<?= $csrf ?>">
              <button type="submit" name="delete_one" value="<?= htmlspecialchars($id) ?>" class="btn btn-sm btn-outline-danger" data-confirm="<?= te('chat.delete_q') ?>"><i class="fas fa-trash-alt"></i> <?= te('common.delete') ?></button>
            </form>
          </div>
          <div class="card-body chat-log">
            <?php $lastPage = null; foreach ($turns as $turn): ?>
              <?php if ($turn['page'] !== $lastPage): $lastPage = $turn['page']; ?>
                <p class="chat-log__page"><i class="fas fa-file-alt"></i> <?= htmlspecialchars($turn['page'] !== '' ? $turn['page'] : '—') ?></p>
              <?php endif; ?>
              <div class="chat-log__msg chat-log__msg--visitor">
                <div class="chat-log__meta"><?= te('chat.visitor') ?> · <?= htmlspecialchars($turn['created_at']) ?></div>
                <div class="chat-log__text"><?= htmlspecialchars($turn['question']) ?></div>
              </div>
              <div class="chat-log__msg chat-log__msg--ai">
                <div class="chat-log__meta">
                  <?= te('chat.ai') ?>
                  <?php if ($turn['status'] !== 'ok'): ?>
                    <span class="badge badge-<?= $turn['status'] === 'error' ? 'danger' : 'warning' ?>"><?= te('chat.status.' . $turn['status']) ?></span>
                  <?php endif; ?>
                </div>
                <?php if ($turn['answer'] !== ''): ?>
                  <div class="chat-log__text"><?= htmlspecialchars($turn['answer']) ?></div>
                <?php else: ?>
                  <div class="chat-log__text text-muted"><?= te($turn['status'] === 'ok' ? 'chat.no_text' : 'chat.no_answer') ?></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

<?php else: ?>
        <!-- KPI tiles -->
        <div class="row">
          <?php foreach ([
              ['bg-success',   'fas fa-comments',        $stats['conversations'], 'chat.total'],
              ['bg-warning',   'fas fa-calendar-plus',   $stats['this_month'],    'chat.this_month'],
              ['bg-secondary', 'fas fa-question-circle', $stats['questions'],     'chat.questions'],
          ] as [$color, $icon, $value, $label]): ?>
            <div class="col-md-4">
              <div class="small-box <?= $color ?>">
                <div class="inner"><h3><?= (int)$value ?></h3><p><?= te($label) ?></p></div>
                <div class="icon"><i class="<?= $icon ?>"></i></div>
                <span class="small-box-footer"><?= te('chat.excl_admin') ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Conversation list -->
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-comments mr-1"></i><?= te('chat.title') ?><span class="badge badge-light ml-1"><?= te('common.items', ['n' => $total]) ?></span></h3>
            <div class="card-tools">
              <a href="chat-history.php?<?= htmlspecialchars(http_build_query($filter + ['export' => 1])) ?>" class="btn btn-tool" title="<?= te('common.csv_export') ?>"><i class="fas fa-file-csv"></i> CSV</a>
            </div>
          </div>
          <div class="card-body border-bottom py-2">
            <form method="GET" class="chat-filter">
              <input type="date" name="from" class="form-control form-control-sm" value="<?= $from ?>" aria-label="<?= te('chat.from') ?>" title="<?= te('chat.from') ?>" />
              <span>〜</span>
              <input type="date" name="to" class="form-control form-control-sm" value="<?= $to ?>" aria-label="<?= te('chat.to') ?>" title="<?= te('chat.to') ?>" />
              <input type="text" name="q" class="form-control form-control-sm chat-filter__q" placeholder="<?= te('chat.search_ph') ?>" value="<?= htmlspecialchars($search) ?>" />
              <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> <?= te('common.search') ?></button>
              <?php if ($filter): ?><a href="chat-history.php" class="btn btn-sm btn-default"><?= te('common.clear') ?></a><?php endif; ?>
            </form>
          </div>

          <form method="POST">
            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <div class="card-body table-responsive p-0">
              <table class="table table-hover table-striped admin-table mb-0">
                <thead>
                  <tr>
                    <th style="width:36px;"><input type="checkbox" id="selectAll" aria-label="<?= te('common.select_all') ?>"></th>
                    <th><?= te('chat.col.date') ?></th>
                    <th><?= te('chat.col.first') ?></th>
                    <th><?= te('chat.col.messages') ?></th>
                    <th><?= te('chat.col.page') ?></th>
                    <th class="text-right"><?= te('col.actions') ?></th>
                  </tr>
                </thead>
                <tbody>
                <?php if (!$conversations): ?>
                  <tr><td colspan="6" class="empty-row"><i class="fas fa-comments"></i><?= te('chat.empty') ?></td></tr>
                <?php else: foreach ($conversations as $c): $url = 'chat-history.php?' . http_build_query(['id' => $c['conversation_id']] + $filter); ?>
                  <tr>
                    <td><input type="checkbox" name="ids[]" value="<?= htmlspecialchars($c['conversation_id']) ?>" class="rowCheck"></td>
                    <td><?= htmlspecialchars(substr($c['started_at'], 0, 16)) ?></td>
                    <td class="link-cell">
                      <a href="<?= htmlspecialchars($url) ?>" title="<?= htmlspecialchars($c['first_question']) ?>"><?= htmlspecialchars($c['first_question']) ?></a>
                      <?php if ($c['is_admin']): ?><span class="badge badge-secondary"><?= te('chat.admin') ?></span><?php endif; ?>
                    </td>
                    <td class="count-cell"><?= (int)$c['messages'] ?></td>
                    <td class="msg-cell" title="<?= htmlspecialchars($c['page']) ?>"><?= htmlspecialchars($c['page']) ?></td>
                    <td class="text-right">
                      <a href="<?= htmlspecialchars($url) ?>" class="btn btn-xs btn-outline-primary"><i class="fas fa-eye"></i> <?= te('chat.view') ?></a>
                      <button type="submit" name="delete_one" value="<?= htmlspecialchars($c['conversation_id']) ?>" class="btn btn-xs btn-outline-danger" data-confirm="<?= te('chat.delete_q') ?>"><i class="fas fa-trash-alt"></i> <?= te('common.delete') ?></button>
                    </td>
                  </tr>
                <?php endforeach; endif; ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer clearfix">
              <button type="submit" class="btn btn-sm btn-danger" id="bulkDeleteBtn" disabled data-confirm="<?= te('chat.bulk_q') ?>">
                <i class="fas fa-trash-alt"></i> <?= te('common.bulk_delete') ?> (<span id="bulkSelectedCount">0</span>)
              </button>
              <?php if ($totalPages > 1): ?>
                <ul class="pagination pagination-sm m-0 float-right">
                  <?php for ($p = max(1, $page - 4); $p <= min($totalPages, $page + 4); $p++): ?>
                    <li class="page-item<?= $p === $page ? ' active' : '' ?>">
                      <a class="page-link" href="?<?= htmlspecialchars(http_build_query($filter + ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                  <?php endfor; ?>
                </ul>
              <?php endif; ?>
            </div>
          </form>
        </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
