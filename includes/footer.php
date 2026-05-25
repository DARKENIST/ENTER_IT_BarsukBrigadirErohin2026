<footer class="footer">
    <div class="footer-container">
        <div class="footer-columns">
            <!-- Компания -->
            <div class="footer-col">
                <h3>Компания</h3>
                <ul>
                    <li><a href="#">Сертификаты</a></li>
                    <li><a href="#">Производители</a></li>
                    <li><a href="#">Юридические лица</a></li>
                </ul>
            </div>

            <!-- Актуальные предложения -->
            <div class="footer-col">
                <h3>Актуальные предложения</h3>
                <ul>
                    <li><a href="#">Бензопилы</a></li>
                    <li><a href="#">Абразивные инструменты</a></li>
                    <li><a href="#">Перфораторы</a></li>
                    <li><a href="#">Газонокосилки</a></li>
                    <li><a href="#">Культиваторы</a></li>
                </ul>
            </div>

            <!-- Информация для заказа -->
            <div class="footer-col">
                <h3>Информация для заказа</h3>
                <ul>
                    <li><a href="#">Каталог</a></li>
                    <li><a href="#">Доставка и оплата</a></li>
                    <li><a href="#">Доставка транспортной компанией</a></li>
                    <li><a href="#">Обмен и возврат</a></li>
                </ul>
            </div>

            <!-- Оставайтесь на связи -->
            <div class="footer-col">
                <h3>Оставайтесь на связи</h3>
                <div class="contact-phone">
                    <span>Прием заказов по телефону:</span>
                    <a href="tel:+73832637510">+7 (383) 263-75-10</a>
                    <span class="work-time">(с 07:00 до 02:00)</span>
                </div>
                <div class="feedback-link">
                    <a href="#">Обратная связь</a>
                </div>
                <div class="subscribe">
                    <p>Следите за новинками и акциями:</p>
                    <form action="#" method="post">
                        <input type="email" placeholder="Введите email" required>
                        <button type="submit">Подпишитесь</button>
                    </form>
                    <small>
                        Подписывайтесь на рассылку. Вы соглашаетесь с условиями 
                        <a href="#">политики конфиденциальности</a> и 
                        <a href="#">политикой обработки персональных данных</a>.
                    </small>
                </div>
            </div>
        </div>

        <!-- Строка с адресом самовывоза -->
        <div class="footer-address">
            <strong>Адрес для самовывоза:</strong> 630033, г. Новосибирск, ул. Тюменская д.8
        </div>

        <!-- платежные системы, копирайт, юридическая информация -->
        <div class="footer-bottom">
            <div class="payment-icons">
                <span>Принимаем к оплате:</span>
                <img src="images/visa.png" alt="Visa">
                <img src="images/mastercard.png" alt="Mastercard">
                <img src="images/mir.png" alt="mir">
            </div>
            <div class="copyright">
                © 2002–2026 Барсук Бригадир<br>
                Все права защищены
            </div>
            <div class="legal">
                Информация на сайте barsukbrigadir.ru не является публичной офертой.<br>
                <a href="#">Политика конфиденциальности</a>
            </div>
        </div>
    </div>
</footer>

<!-- Стили футера-->
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .footer {
        width: 100%;
        background-color: #f8f8f8;
        font-family: Arial, sans-serif;
        border-top: 1px solid #e0e0e0;
        margin-top: 40px;
    }

    .footer-container {
        max-width: 1920px;
        margin: 0 auto;
        padding: 40px 40px 20px 40px;
    }

    /* 4 колонки */
    .footer-columns {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 30px;
        margin-bottom: 30px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 30px;
    }

    .footer-col {
        flex: 1;
        min-width: 200px;
    }

    .footer-col h3 {
        font-size: 18px;
        margin-bottom: 15px;
        color: #222;
        font-weight: 700;
    }

    .footer-col ul {
        list-style: none;
    }

    .footer-col ul li {
        margin-bottom: 8px;
    }

    .footer-col ul li a {
        text-decoration: none;
        color: #555;
        font-size: 14px;
        transition: color 0.2s;
    }

    .footer-col ul li a:hover {
        color: #FC8507;
    }

    /* контакты и подписка */
    .contact-phone {
        margin-bottom: 15px;
    }
    .contact-phone span {
        display: block;
        font-size: 14px;
        color: #333;
    }
    .contact-phone a {
        font-size: 20px;
        font-weight: bold;
        color: #222;
        text-decoration: none;
    }
    .work-time {
        font-size: 12px;
        color: #777;
    }
    .feedback-link {
        margin: 15px 0;
    }
    .feedback-link a {
        color: #FC8507;
        text-decoration: none;
        font-weight: 500;
    }
    .subscribe p {
        margin: 10px 0 5px;
        font-size: 14px;
        font-weight: 500;
    }
    .subscribe form {
        display: flex;
        margin: 10px 0;
    }
    .subscribe input {
        flex: 1;
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px 0 0 4px;
        outline: none;
    }
    .subscribe button {
        background-color: #FC8507;
        border: none;
        padding: 8px 16px;
        color: white;
        font-weight: bold;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        transition: background 0.2s;
    }
    .subscribe button:hover {
        background-color: #e07606;
    }
    .subscribe small {
        display: block;
        font-size: 11px;
        color: #777;
        line-height: 1.4;
    }
    .subscribe small a {
        color: #FC8507;
        text-decoration: none;
    }

    /* адрес самовывоза */
    .footer-address {
        margin-bottom: 20px;
        font-size: 14px;
        color: #333;
        text-align: left;
        border-bottom: 1px solid #ddd;
        padding-bottom: 20px;
    }

    /* нижняя плашка */
    .footer-bottom {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        font-size: 13px;
        color: #555;
    }
    .payment-icons {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .payment-icons img {
        height: 24px;
        width: auto;
    }
    .copyright {
        text-align: center;
        line-height: 1.4;
    }
    .legal {
        text-align: right;
        line-height: 1.4;
    }
    .legal a {
        color: #FC8507;
        text-decoration: none;
    }

    /* адаптив */
    @media (max-width: 768px) {
        .footer-columns {
            flex-direction: column;
        }
        .footer-bottom {
            flex-direction: column;
            text-align: center;
        }
        .legal {
            text-align: center;
        }
        .footer-container {
            padding: 30px 20px;
        }
    }
</style>