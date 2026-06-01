<!-- Здесь будет часть скрипта для авторизации, нужно подключение бд тоже 
 
-->

<?php include 'includes/header.php'; ?>
<div class="account-container">
    <div class="account-sidebar">
        <h3><?= htmlspecialchars($user['full_name']) ?></h3>
        <ul>
            <li><a href="#profile">Профиль</a></li>
            <li><a href="#orders">Мои заказы</a></li>
            <li><a href="#discounts">Мои скидки</a></li>
            <li><a href="#favorites">Избранное</a></li>
            <li><a href="logout.php">Выйти</a></li>
        </ul>
    </div>
    <div class="account-content">
        <?php if ($message): ?>
            <p class="success"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <!-- Блок профиля -->
        <section id="profile">
            <h2>Настройка профиля</h2>
            <div class="profile-info">
                <p><strong>Тип аккаунта:</strong> Физическое лицо</p>
                <p><strong>Статус:</strong> Активный</p>
                <p><strong>Дата регистрации:</strong> <?= date('d.m.Y', strtotime($user['created_at'])) ?></p>
            </div>
            <form method="post" class="profile-form">
                <label>Email (Логин):</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                <label>Новый пароль:</label>
                <input type="password" name="new_password" placeholder="Введите новый пароль" form="pwd-form">
                <label>ФИО</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>">
                <div class="checkboxes">
                    <label>
                        <input type="checkbox" name="subscribe_news" <?= $user['subscribe_news'] ? 'checked' : '' ?>> 
                        Получать информационные сообщения на E-mail
                    </label>
                    <label>
                        <input type="checkbox" name="subscribe_promo" <?= $user['subscribe_promo'] ? 'checked' : '' ?>> 
                        Получать информацию о скидках, новинках и выгодных предложениях по E-mail
                    </label>
                </div>
                <button type="submit" name="update_profile">Сохранить изменения</button>
            </form>
            <form method="post" id="pwd-form" style="margin-top: 20px;">
                <label>Текущий пароль:</label>
                <input type="password" name="old_password" required>
                <label>Новый пароль:</label>
                <input type="password" name="new_password" required>
                <button type="submit" name="change_password">Сменить пароль</button>
            </form>
            <form method="post" onsubmit="return confirm('Вы уверены, что хотите удалить профиль? Это действие необратимо.')">
                <button type="submit" name="delete_profile" class="delete-btn">Удалить профиль</button>
            </form>
        </section>

        <!-- Мои заказы -->
        <section id="orders">
            <h2>Мои заказы</h2>
            <?php if (empty($orders)): ?>
                <p>У вас пока нет заказов.</p>
            <?php else: ?>
                <table class="orders-table">
                    <thead>
                        <tr><th>№ заказа</th><th>Дата</th><th>Статус</th><th>Сумма</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['order_number']) ?></td>
                            <td><?= date('d.m.Y', strtotime($order['order_date'])) ?></td>
                            <td><?= htmlspecialchars($order['status']) ?></td>
                            <td><?= number_format($order['total_amount'], 0, ',', ' ') ?> ₽</td>
                            <td><a href="order.php?id=<?= $order['id'] ?>">Детали</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

        <!-- Мои скидки (заглушка) -->
        <section id="discounts">
            <h2>Мои скидки</h2>
            <p>Информация о персональных скидках будет доступна после накопления истории покупок.</p>
        </section>

        <!-- Избранное -->
        <section id="favorites">
            <h2>Избранное</h2>
            <?php if (empty($favorites)): ?>
                <p>Список избранных товаров пуст.</p>
            <?php else: ?>
                <div class="favorites-grid">
                    <?php foreach ($favorites as $fav): ?>
                        <div class="fav-item">
                            <img src="<?= htmlspecialchars($fav['image_path']) ?>" alt="">
                            <h4><?= htmlspecialchars($fav['name']) ?></h4>
                            <div class="price"><?= number_format($fav['price'], 0, ',', ' ') ?> ₽</div>
                            <a href="product.php?id=<?= $fav['id'] ?>" class="btn">Перейти</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php include 'includes/footer.php'; ?>