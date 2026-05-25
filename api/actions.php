<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

$tok = visitor_token();
$u   = current_user();
$uid = $u['id'] ?? null;

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    if ($action === 'toggle_fav') {
        $type = $_POST['type'] ?? '';
        $id   = (int)($_POST['id'] ?? 0);
        if (!in_array($type, ['design','product'], true) || $id < 1) throw new Exception('Bad input');
        $stmt = db()->prepare('SELECT id FROM favorites WHERE visitor_token=? AND item_type=? AND item_id=?');
        $stmt->execute([$tok, $type, $id]);
        $row = $stmt->fetch();
        if ($row) {
            db()->prepare('DELETE FROM favorites WHERE id=?')->execute([$row['id']]);
            $isFav = false;
        } else {
            db()->prepare('INSERT INTO favorites(visitor_token,user_id,item_type,item_id) VALUES (?,?,?,?)')
               ->execute([$tok, $uid, $type, $id]);
            $isFav = true;
        }
        $cntStmt = db()->prepare(
    'SELECT COUNT(*) FROM favorites WHERE visitor_token=?'
);
$cntStmt->execute([$tok]);
$cnt = (int)$cntStmt->fetchColumn();

        echo json_encode(['ok'=>true, 'is_fav'=>$isFav, 'fav_count'=>$cnt]);
        exit;
    }

    if ($action === 'add_cart') {
        $type = $_POST['type'] ?? '';
        $id   = (int)($_POST['id'] ?? 0);
        if (!in_array($type, ['design','product'], true) || $id < 1) throw new Exception('Bad input');
        if ($type === 'design') {
            $stmt = db()->prepare('SELECT id,title AS name,price_pkr AS price,image_url AS img FROM designs WHERE id=?');
        } else {
            $stmt = db()->prepare('SELECT id,name,price_pkr AS price,image_url AS img FROM products WHERE id=?');
        }
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if (!$item) throw new Exception('Item not found');
        $key = ($type==='design'?'d':'p') . $id;

        $exists = db()->prepare('SELECT id,qty FROM cart_items WHERE visitor_token=? AND item_key=?');
        $exists->execute([$tok, $key]);
        $row = $exists->fetch();
        if ($row) {
            db()->prepare('UPDATE cart_items SET qty=qty+1 WHERE id=?')->execute([$row['id']]);
        } else {
            db()->prepare('INSERT INTO cart_items(visitor_token,user_id,item_key,item_type,item_id,name,price,img,qty) VALUES (?,?,?,?,?,?,?,?,1)')
                ->execute([$tok, $uid, $key, $type, $id, $item['name'], (int)$item['price'], $item['img']]);
        }
        $stmt = db()->prepare('SELECT COALESCE(SUM(qty),0) FROM cart_items WHERE visitor_token=?');
        $stmt->execute([$tok]);
        echo json_encode(['ok'=>true, 'name'=>$item['name'], 'cart_count'=>(int)$stmt->fetchColumn()]);
        exit;
    }

    if ($action === 'update_qty') {
        $key = $_POST['key'] ?? '';
        $delta = (int)($_POST['delta'] ?? 0);
        $stmt = db()->prepare('SELECT id,qty FROM cart_items WHERE visitor_token=? AND item_key=?');
        $stmt->execute([$tok, $key]);
        $row = $stmt->fetch();
        if (!$row) throw new Exception('Not in cart');
        $newQty = $row['qty'] + $delta;
        if ($newQty < 1) {
            db()->prepare('DELETE FROM cart_items WHERE id=?')->execute([$row['id']]);
        } else {
            db()->prepare('UPDATE cart_items SET qty=? WHERE id=?')->execute([$newQty, $row['id']]);
        }
        echo json_encode(['ok'=>true]);
        exit;
    }

    if ($action === 'remove_cart') {
        $key = $_POST['key'] ?? '';
        db()->prepare('DELETE FROM cart_items WHERE visitor_token=? AND item_key=?')->execute([$tok, $key]);
        echo json_encode(['ok'=>true]);
        exit;
    }

    throw new Exception('Unknown action');
} catch (Throwable $ex) {
    http_response_code(400);
    echo json_encode(['ok'=>false, 'error'=>$ex->getMessage()]);
}
