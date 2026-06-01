<!-- Тут тоже должен быть скрипт авторизации, но для этого нужна бд 
 
-->

<?php include 'includes/header.php'; ?>
<div class="auth-container">
    <h2>Регистрация</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Email (логин) *</label>
        <input type="email" name="email" required>
        <label>Пароль *</label>
        <input type="password" name="password" required>
        <label>ФИО *</label>
        <input type="text" name="full_name" required>
        <label>Телефон</label>
        <input type="tel" name="phone">
        <label>
            <input type="checkbox" name="subscribe_news"> Получать информационные сообщения на E-mail
        </label>
        <label>
            <input type="checkbox" name="subscribe_promo"> Получать информацию о скидках и новинках
        </label>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>
<?php include 'includes/footer.php'; ?>