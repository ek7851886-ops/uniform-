<?php
// Shared helper functions

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function formatPrice($amount) {
    return CURRENCY . number_format((float)$amount, 0);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

function redirect($path) {
    header('Location: ' . SITE_URL . '/' . ltrim($path, '/'));
    exit;
}

// ---- Cart is stored in the session as: $_SESSION['cart'][product_id_size] = [...] ----
function getCart() {
    return $_SESSION['cart'] ?? [];
}

function cartCount() {
    $count = 0;
    foreach (getCart() as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function cartTotal() {
    $total = 0;
    foreach (getCart() as $item) {
        $total += $item['unit_price'] * $item['quantity'];
    }
    return $total;
}

function addToCart($product, $size, $qty, $notes = '') {
    $key = $product['id'] . '_' . $size;
    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][$key] = [
            'product_id' => $product['id'],
            'name' => $product['name'],
            'size' => $size,
            'quantity' => $qty,
            'unit_price' => $product['price'],
            'image' => $product['image'],
            'notes' => $notes,
        ];
    }
}

function removeFromCart($key) {
    unset($_SESSION['cart'][$key]);
}

function clearCart() {
    unset($_SESSION['cart']);
}

// ---- Simple flash messages ----
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function orderStatusLabel($status) {
    $labels = [
        'pending' => 'Pending Confirmation',
        'confirmed' => 'Confirmed',
        'stitching' => 'Stitching in Progress',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];
    return $labels[$status] ?? ucfirst($status);
}

function orderStatusBadgeClass($status) {
    $classes = [
        'pending' => 'secondary',
        'confirmed' => 'info',
        'stitching' => 'primary',
        'out_for_delivery' => 'warning',
        'delivered' => 'success',
        'cancelled' => 'danger',
    ];
    return $classes[$status] ?? 'secondary';
}
