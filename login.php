<!-- Тут должен быть сам скрипт авторизации, но это уже в битриксе, так как необходима бд, записывающая все данные о пользователе 
 
-->


<?php include 'includes/header.php'; ?>
<div class="auth-container">
    <h2>Вход в личный кабинет</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Пароль</label>
        <input type="password" name="password" required>
        <button type="submit">Войти</button>
    </form>
    <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</div>
<?php include 'includes/footer.php'; ?>