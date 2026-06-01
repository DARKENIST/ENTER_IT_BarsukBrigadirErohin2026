
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интернет-магазин</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="header">
    <div class="top-bar">
    <a href="index.php" style="text-decoration: none; color: inherit;">
        <span>ИНТЕРНЕТ-МАГАЗИН</span>
    </a>
</div>
    <div class="main-header">
        <div class="top-row">
            <div class="logo-area">
                <div class="brand">BARSUK BRIGADIR</div>
                <div class="slogan">Инструменты и расходники</div>
            </div>
            <div class="contact-area">
                <div class="contact-item">
                    <img src="images/icon-location.png" alt="location">
                    <span>Новосибирск</span>
                </div>
                <div class="contact-item">
                    <img src="images/icon-phone.png" alt="phone">
                    <span>+7 (383) 263-75-10</span>
                </div>
                <div class="contact-item">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="account.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;">
                            <img src="images/icon-user.png" alt="user">
                                <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'Личный кабинет') ?></span>
                         </a>
                    <?php else: ?>
                        <a href="#" id="openAuthModal" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;">
                            <img src="images/icon-user.png" alt="user">
                                <span>Личный кабинет</span>
                        </a>
    <?php endif; ?>
</div>
                </div>
            </div>
        </div>
        <div class="middle-row">
            <div class="catalog-block">
                <a href="catalog.php" class="catalog-btn">Каталог</a>
                <div class="search-block">
                    <input type="text" placeholder="Поиск по каталогу">
                    <button>🔍</button>
                </div>
            </div>
            <div class="action-icons">
                <div class="icon">
                    <img src="images/icon-compare.png" alt="compare">
                    <span>Сравнение</span>
                </div>
                <div class="icon">
                    <img src="images/icon-favorite.png" alt="favorite">
                    <span>Избранное</span>
                </div>
                <div class="icon">
                    <a href="cart.php" style="text-decoration: none; color: inherit;">
                        <img src="images/icon-cart.png" alt="cart">
                             <span>Корзина</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="bottom-menu">
            <a href="#">АКЦИИ</a>
            <a href="#">ПРОИЗВОДИТЕЛИ</a>
            <a href="#">ОПЛАТА</a>
            <a href="#">ДОСТАВКА</a>
            <a href="#">КОНТАКТЫ</a>
            <a href="#">ЮРИДИЧЕСКИМ ЛИЦАМ</a>
        </div>
    </div>
</div>