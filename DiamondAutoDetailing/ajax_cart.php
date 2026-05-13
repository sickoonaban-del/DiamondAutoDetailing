<?php
// ============================================
// AJAX Cart Handler
// ============================================
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id    = (int)$_SESSION['user_id'];
$action     = $_POST['action'] ?? '';
$service_id = (int)($_POST['service_id'] ?? 0);
$cart_id    = (int)($_POST['cart_id'] ?? 0);

function getCartCount($conn, $user_id) {
    $res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
    $row = $res->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

switch ($action) {
    case 'add':
        if (!$service_id) { echo json_encode(['success'=>false]); exit; }
        $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND service_id=?");
        $check->bind_param("ii", $user_id, $service_id);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc();
        if ($existing) {
            $new_qty = $existing['quantity'] + 1;
            $conn->query("UPDATE cart SET quantity=$new_qty WHERE id={$existing['id']}");
        } else {
            $ins = $conn->prepare("INSERT INTO cart (user_id, service_id, quantity) VALUES (?,?,1)");
            $ins->bind_param("ii", $user_id, $service_id);
            $ins->execute();
        }
        echo json_encode(['success' => true, 'cart_count' => getCartCount($conn, $user_id)]);
        break;

    case 'update':
        $qty = (int)($_POST['qty'] ?? 1);
        if ($qty < 1) $qty = 1;
        if ($qty > 10) $qty = 10;
        $conn->query("UPDATE cart SET quantity=$qty WHERE id=$cart_id AND user_id=$user_id");
        // Recalculate subtotal
        $res = $conn->query("SELECT c.quantity, s.price FROM cart c JOIN services s ON c.service_id=s.id WHERE c.id=$cart_id");
        $row = $res->fetch_assoc();
        $subtotal = $row ? $row['quantity'] * $row['price'] : 0;
        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount($conn, $user_id),
            'subtotal'   => '₱' . number_format($subtotal, 2)
        ]);
        break;

    case 'remove':
        $conn->query("DELETE FROM cart WHERE id=$cart_id AND user_id=$user_id");
        echo json_encode(['success' => true, 'cart_count' => getCartCount($conn, $user_id)]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
