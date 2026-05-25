<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $image = $_POST['image'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 1);

    if ($id && $name && $price) {
        // Инициализируем корзину в сессии
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Если товар уже есть, увеличиваем количество
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$id] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => $quantity
            ];
        }
    }
}

// Возвращаемся на предыдущую страницу
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;