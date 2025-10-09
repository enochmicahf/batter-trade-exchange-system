<?php

require_once 'database.php';

function create_trade_proposal($proposer_id, $responder_id, $proposer_product_ids, $responder_product_id) {
    $pdo = get_db_connection();
    $pdo->beginTransaction();

    try {
        // Create the trade
        $stmt = $pdo->prepare("INSERT INTO trades (proposer_id, responder_id) VALUES (?, ?)");
        $stmt->execute([$proposer_id, $responder_id]);
        $trade_id = $pdo->lastInsertId();

        // Add proposer's items to the trade
        foreach ($proposer_product_ids as $product_id) {
            $stmt = $pdo->prepare("INSERT INTO trade_items (trade_id, product_id, user_id) VALUES (?, ?, ?)");
            $stmt->execute([$trade_id, $product_id, $proposer_id]);
        }

        // Add responder's item to the trade
        $stmt = $pdo->prepare("INSERT INTO trade_items (trade_id, product_id, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$trade_id, $responder_product_id, $responder_id]);

        $pdo->commit();
        return $trade_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function get_trades_for_user($user_id) {
    $pdo = get_db_connection();
    // Get trades where the user is either the proposer or responder
    $stmt = $pdo->prepare(
        "SELECT t.*,
                proposer.email as proposer_email,
                responder.email as responder_email
         FROM trades t
         JOIN users proposer ON t.proposer_id = proposer.id
         JOIN users responder ON t.responder_id = responder.id
         WHERE t.proposer_id = ? OR t.responder_id = ?
         ORDER BY t.created_at DESC"
    );
    $stmt->execute([$user_id, $user_id]);
    $trades = $stmt->fetchAll();

    // For each trade, get the items being traded
    for ($i = 0; $i < count($trades); $i++) {
        $stmt = $pdo->prepare(
            "SELECT ti.*, p.name, p.value, p.image_url
             FROM trade_items ti
             JOIN products p ON ti.product_id = p.id
             WHERE ti.trade_id = ?"
        );
        $stmt->execute([$trades[$i]['id']]);
        $trades[$i]['items'] = $stmt->fetchAll();
    }

    return $trades;
}

function update_trade_status($trade_id, $status) {
    $pdo = get_db_connection();

    // If accepting, we need to swap ownership of the products
    if ($status === 'accepted') {
        $pdo->beginTransaction();
        try {
            // Get trade info
            $stmt = $pdo->prepare("SELECT * FROM trades WHERE id = ?");
            $stmt->execute([$trade_id]);
            $trade = $stmt->fetch();

            // Get trade items
            $stmt = $pdo->prepare("SELECT * FROM trade_items WHERE trade_id = ?");
            $stmt->execute([$trade_id]);
            $items = $stmt->fetchAll();

            $proposer_items = [];
            $responder_items = [];
            foreach($items as $item) {
                if ($item['user_id'] == $trade['proposer_id']) {
                    $proposer_items[] = $item['product_id'];
                } else {
                    $responder_items[] = $item['product_id'];
                }
            }

            // Swap ownership
            $stmt = $pdo->prepare("UPDATE products SET user_id = ? WHERE id = ?");
            foreach ($proposer_items as $product_id) {
                $stmt->execute([$trade['responder_id'], $product_id]);
            }
            foreach ($responder_items as $product_id) {
                $stmt->execute([$trade['proposer_id'], $product_id]);
            }

            // Update trade status
            $stmt = $pdo->prepare("UPDATE trades SET status = ? WHERE id = ?");
            $stmt->execute([$status, $trade_id]);

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    } else { // For 'rejected' or other statuses, just update the status
        $stmt = $pdo->prepare("UPDATE trades SET status = ? WHERE id = ?");
        $stmt->execute([$status, $trade_id]);
    }
}