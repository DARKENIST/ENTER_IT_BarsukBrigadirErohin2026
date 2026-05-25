<?php
session_start();
$title = 'Корзина';
include 'includes/header.php';
?>

<div class="cart-container">
    <h1>Корзина</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <p class="empty-cart">Ваша корзина пуста. <a href="catalog.php">Перейти в каталог</a></p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $id => $item):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td class="cart-image">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    </td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo number_format($item['price'], 0, ',', ' '); ?> ₽</td>
                    <td>
                        <form action="update_cart.php" method="post" class="quantity-form">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" step="1">
                            <button type="submit">Обновить</button>
                        </form>
                    </td>
                    <td><?php echo number_format($subtotal, 0, ',', ' '); ?> ₽</td>
                    <td><a href="remove_from_cart.php?id=<?php echo $id; ?>" class="remove-btn">Удалить</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="total-label"><strong>Итого:</strong></td>
                    <td colspan="2" class="total-amount"><strong><?php echo number_format($total, 0, ',', ' '); ?> ₽</strong></td>
                </tr>
            </tfoot>
        </table>
        <div class="cart-actions">
            <a href="catalog.php" class="continue-btn">Продолжить покупки</a>
            <a href="checkout.php" class="checkout-btn">Оформить заказ</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>