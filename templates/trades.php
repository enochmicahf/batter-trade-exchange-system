<?php
session_start();
require_once '../src/auth.php';
require_once '../src/trades.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$user_id = $_SESSION['user_id'];
$trades = get_trades_for_user($user_id);

function display_items($items, $trade_user_id) {
    $html = '<ul>';
    foreach ($items as $item) {
        if ($item['user_id'] == $trade_user_id) {
            $html .= '<li>' . htmlspecialchars($item['name']) . ' (Value: ' . htmlspecialchars($item['value']) . ')</li>';
        }
    }
    $html .= '</ul>';
    return $html;
}

include 'header.php';
?>

<h1>My Trades</h1>

<h2>Trade Proposals</h2>
<?php if (empty($trades)): ?>
    <p>You have no active trades.</p>
<?php else: ?>
    <?php foreach ($trades as $trade): ?>
        <div>
            <h3>Trade with <?= ($trade['proposer_id'] == $user_id) ? htmlspecialchars($trade['responder_email']) : htmlspecialchars($trade['proposer_email']) ?></h3>
            <p>Status: <strong><?= htmlspecialchars($trade['status']) ?></strong></p>

            <div>
                <h4>
                    <?php if ($trade['proposer_id'] == $user_id): ?>
                        You offered:
                    <?php else: ?>
                        <?= htmlspecialchars($trade['proposer_email']) ?> offered:
                    <?php endif; ?>
                </h4>
                <?= display_items($trade['items'], $trade['proposer_id']) ?>
            </div>

            <div>
                <h4>
                    <?php if ($trade['responder_id'] == $user_id): ?>
                        You are offered:
                    <?php else: ?>
                       <?= htmlspecialchars($trade['responder_email']) ?> is offered:
                    <?php endif; ?>
                </h4>
                <?= display_items($trade['items'], $trade['responder_id']) ?>
            </div>

            <?php if ($trade['status'] == 'pending' && $trade['responder_id'] == $user_id): ?>
                <form action="/trades/action" method="post" style="display:inline;">
                    <input type="hidden" name="trade_id" value="<?= $trade['id'] ?>">
                    <button type="submit" name="action" value="accepted">Accept</button>
                </form>
                <form action="/trades/action" method="post" style="display:inline;">
                    <input type="hidden" name="trade_id" value="<?= $trade['id'] ?>">
                    <button type="submit" name="action" value="rejected">Reject</button>
                </form>
            <?php endif; ?>
            <hr>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'footer.php'; ?>