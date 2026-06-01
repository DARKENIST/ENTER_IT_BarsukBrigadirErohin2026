<?php include 'includes/header.php'; ?>

<!-- Рекламный баннер -->
<div class="heroimage">
    <img src="images/adbanner.png" alt="Реклама">
</div>

<!-- Категории -->
<div class="row-two-columns">
    <div class="column">
        <section class="popular-categories">
            <h2>ПОПУЛЯРНЫЕ КАТЕГОРИИ</h2>
            <div class="categories-grid">
                <div class="category-card"><a href="#"><img src="images/lawnmowers.png"><h3>Газонокосилки</h3><p>102 товара</p></a></div>
                <div class="category-card"><a href="#"><img src="images/trimeri.png"><h3>Триммеры</h3><p>56 товаров</p></a></div>
                <div class="category-card"><a href="#"><img src="images/saws.png"><h3>Пилы</h3><p>32 товара</p></a></div>
                <div class="category-card"><a href="#"><img src="images/abraziv.png"><h3>Абраз. инструменты</h3><p>1 204 товара</p></a></div>
                <div class="category-card"><a href="#"><img src="images/hoztovari.png"><h3>Хозтовары</h3><p>2 048 товаров</p></a></div>
            </div>
        </section>
    </div>
    <div class="column">
        <section class="subscribe-banner">
            <div class="subscribe-content">
                <p>Подпишись и получи скидку на первый заказ</p>
                <a href="#" class="subscribe-btn">Подписаться</a>
            </div>
        </section>
    </div>
</div>

<!-- Хиты продаж -->
<section class="hits fullwidth">
    <h2>ХИТЫ ПРОДАЖ</h2>
    <div class="products-grid">
        <div class="product-card"><img src="images/drill.png"><h3>Дрель-шуруповерт METABO PowerMaxx BS Basic 2х2,0 Ач, кейс, ЗУ LC 40</h3><div class="price">7 999 ₽</div><a href="#" class="btn-cart">В корзину</a></div>
        <div class="product-card"><img src="images/ladder.png"><h3>Лестница-стремянка трехсекционная АЛЮМЕТ 5309 3х9 [5309]</h3><div class="price">13 305 ₽</div><a href="#" class="btn-cart">В корзину</a></div>
        <div class="product-card"><img src="images/product-invertor.png"><h3>Сварочный инвертор РЕСАНТА САИ 190 [65/2]</h3><div class="price">11 067 ₽</div><a href="#" class="btn-cart">В корзину</a></div>
        <div class="product-card"><img src="images/stanok.png"><h3>Станок заточной ВИХРЬ ТС-200 [72/7/2]</h3><div class="price">5 031 ₽</div><a href="#" class="btn-cart">В корзину</a></div>
        <div class="product-card"><img src="images/electrostantsiya.png"><h3>Электростанция бензиновая FUBAG TI 1000 инверторная [838978]</h3><div class="price">39 999 ₽</div><a href="#" class="btn-cart">В корзину</a></div>
    </div>
</section>

<!-- Два промо-баннера -->
<section class="promo-banners">
    <div class="promo-card action"><div class="promo-text"><span class="label">АКЦИЯ</span><p>ПОДАРОК ПРИ ПОКУПКЕ НАБОРА ИНСТРУМЕНТОВ</p><a href="#" class="promo-btn">Подробнее</a></div><img src="images/promo1.png"></div>
    <div class="promo-card seasonal"><div class="promo-text"><span class="label">СЕЗОННОЕ ПРЕДЛОЖЕНИЕ</span><p>СКИДКА 10% НА БЕНЗОПИЛЫ HUSQVARNA</p><a href="#" class="promo-btn">Купить</a></div><img src="images/promo2.png"></div>
</section>

<!-- Бренды -->
<section class="brands fullwidth">
    <h2>ПОКУПКИ ПО БРЕНДАМ</h2>
    <div class="brands-grid">
        <div class="brand-item"><img src="images/brand-oregon.png"></div>
        <div class="brand-item"><img src="images/brand-ravos.png"></div>
        <div class="brand-item"><img src="images/brand-rse.png"></div>
        <div class="brand-item"><img src="images/brand-aviora.png"></div>
        <div class="brand-item"><img src="images/brand-patriot.png"></div>
        <div class="brand-item"><img src="images/brand-888.png"></div>
    </div>
</section>

<!-- Новости -->
<section class="news fullwidth">
    <h2>НОВОСТИ</h2>
    <div class="news-grid">
        <div class="news-card"><img src="images/news1.png"><div class="news-content"><h3>Клейкие ленты для ремонта и строительства</h3><p>Вы решились на такое захватывающее и скрупулезное занятие как ремонт...</p><a href="#" class="news-btn">Узнать больше</a></div></div>
        <!-- остальные новости -->
    </div>
</section>

<!-- Модальное окно регистрации -->
<div id="authModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="tabs">
            <button class="tab-btn active" data-tab="physical">Физическое лицо</button>
            <button class="tab-btn" data-tab="legal">Юридическое лицо</button>
        </div>

        <!-- Форма для физического лица -->
        <form id="physicalForm" class="auth-form active">
            <div class="form-group">
                <label>Адрес электронной почты*</label>
                <input type="email" placeholder="sample@mail.ru" required>
            </div>
            <div class="form-group">
                <label>Номер телефона*</label>
                <input type="tel" placeholder="+7 (987) 654-32-10" required>
            </div>
            <div class="form-group">
                <label>Пароль (минимум 6 символов)*</label>
                <input type="password" required>
            </div>
            <div class="form-group">
                <label>ФИО*</label>
                <input type="text" placeholder="Иванов Иван Иванович" required>
            </div>
            <div class="form-group checkbox">
                <label>
                    <input type="checkbox"> Я согласен на политику конфиденциальности
                </label>
            </div>
            <button type="submit" class="register-btn">Зарегистрироваться</button>
            <div class="extra-links">
                <a href="#">Вопросы и бонусы</a>
                <a href="#">Установите тарифы</a>
            </div>
        </form>

        <!-- Форма для юридического лица -->
        <form id="legalForm" class="auth-form">
            <div class="form-group">
                <label>Адрес электронной почты*</label>
                <input type="email" placeholder="sample@mail.ru" required>
            </div>
            <div class="form-group">
                <label>Номер телефона*</label>
                <input type="tel" placeholder="+7 (987) 654-32-10" required>
            </div>
            <div class="form-group">
                <label>Пароль (минимум 6 символов)*</label>
                <input type="password" required>
            </div>
            <div class="form-group">
                <label>Название организации*</label>
                <input type="text" placeholder="Организация" required>
            </div>
            <div class="form-group">
                <label>ФИО*</label>
                <input type="text" placeholder="Иванов Иван Иванович" required>
            </div>
            <div class="form-group">
                <label>ИНН*</label>
                <input type="text" placeholder="000 000 000 000" required>
            </div>
            <div class="form-group checkbox">
                <label>
                    <input type="checkbox"> Я согласен на политику конфиденциальности
                </label>
            </div>
            <button type="submit" class="register-btn">Зарегистрироваться</button>
            <div class="extra-links">
                <a href="#">Вопросы и бонусы</a>
                <a href="#">Установите тарифы</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Получаем элементы
    const modal = document.getElementById('authModal');
    const userBtn = document.getElementById('openAuthModal');
    const closeBtn = document.querySelector('.close');
    const tabBtns = document.querySelectorAll('.tab-btn');
    const forms = document.querySelectorAll('.auth-form');

    // Открытие модального окна при клике на кнопку "Личный кабинет"
    if (userBtn) {
        userBtn.addEventListener('click', function(e) {
            e.preventDefault();
            modal.style.display = 'block';
        });
    }

    // Закрытие по крестику
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

    // Закрытие при клике вне окна
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Переключение вкладок
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            tabBtns.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            forms.forEach(form => form.classList.remove('active'));
            if (tabName === 'physical') {
                document.getElementById('physicalForm').classList.add('active');
            } else {
                document.getElementById('legalForm').classList.add('active');
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>