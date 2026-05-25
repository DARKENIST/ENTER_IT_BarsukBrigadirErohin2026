<?php
$title = 'Заклеивание - клейкие ленты';
include 'includes/header.php';
?>

<div class="subcategory-page">
    <div class="subcategory-hero">
        <div class="hero-image">
            <img src="images/zakleivanie-hero.png" alt="Заклеивание">
        </div>
        <div class="hero-text">
            <h1>ЗАКЛЕИВАНИЕ</h1>
            <p>Мы предлагаем большой выбор клейких и специальных лент для ремонта и строительства бренда Avista.<br>
            Специальные ленты Avista сегодня являются наиболее востребованными на отечественном рынке — они<br>
            доносят высокий уровень потребителей благодаря своим превосходным потребительским свойствам,<br>
            простоте использования, надежности и доступной цене.</p>
        </div>
    </div>

    <div class="subcategory-products-grid">
        <!-- 1 -->
        <div class="subcategory-product-card">
            <img src="images/tape-acrylic.png" alt="Двусторонняя лента на акриловой основе">
            <h3>Двусторонняя Лента На Акриловой Основе</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="tape_acrylic_1">
                <input type="hidden" name="name" value="Двусторонняя Лента На Акриловой Основе">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/tape-acrylic.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 2 -->
        <div class="subcategory-product-card">
            <img src="images/tape-thermal.png" alt="Для защиты термоизоляции">
            <h3>Для Защиты Термоизоляции</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="tape_thermal_2">
                <input type="hidden" name="name" value="Для Защиты Термоизоляции">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/tape-thermal.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 3 -->
        <div class="subcategory-product-card">
            <img src="images/protective-film.png" alt="Защитная пленка">
            <h3>Защитная Пленка</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="protective_film_3">
                <input type="hidden" name="name" value="Защитная Пленка">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/protective-film.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 4 -->
        <div class="subcategory-product-card">
            <img src="images/electrical-tape.png" alt="Изолента">
            <h3>Изолента</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 000 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="electrical_tape_4">
                <input type="hidden" name="name" value="Изолента">
                <input type="hidden" name="price" value="1000000">
                <input type="hidden" name="image" value="images/electrical-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 5 -->
        <div class="subcategory-product-card">
            <img src="images/glue.png" alt="Клей">
            <h3>Клей</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="glue_5">
                <input type="hidden" name="name" value="Клей">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/glue.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 6 -->
        <div class="subcategory-product-card">
            <img src="images/aluminum-tape.png" alt="Лента алюминиевая">
            <h3>Лента Алюминиевая</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="aluminum_tape_6">
                <input type="hidden" name="name" value="Лента Алюминиевая">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/aluminum-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 7 -->
        <div class="subcategory-product-card">
            <img src="images/reinforced-tape.png" alt="Лента армированная">
            <h3>Лента Армированная</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="reinforced_tape_7">
                <input type="hidden" name="name" value="Лента Армированная">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/reinforced-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 8 -->
        <div class="subcategory-product-card">
            <img src="images/silk-tape.png" alt="Лента на шёлковой бумаге">
            <h3>Лента Двусторонняя На "Шёлковой" Бумаге</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="silk_tape_8">
                <input type="hidden" name="name" value="Лента Двусторонняя На Шёлковой Бумаге">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/silk-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 9 -->
        <div class="subcategory-product-card">
            <img src="images/foam-tape.png" alt="Лента на вспененной основе">
            <h3>Лента Двусторонняя На Вспененной Основе</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="foam_tape_9">
                <input type="hidden" name="name" value="Лента Двусторонняя На Вспененной Основе">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/foam-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 10 -->
        <div class="subcategory-product-card">
            <img src="images/polypropylene-tape.png" alt="Лента на полипропиленовой основе">
            <h3>Лента Двусторонняя На Полипропиленовой Основе</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="polyprop_tape_10">
                <input type="hidden" name="name" value="Лента Двусторонняя На Полипропиленовой Основе">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/polypropylene-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 11 -->
        <div class="subcategory-product-card">
            <img src="images/fabric-tape.png" alt="Лента на тканной основе">
            <h3>Лента Двусторонняя На Тканной Основе</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="fabric_tape_11">
                <input type="hidden" name="name" value="Лента Двусторонняя На Тканной Основе">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/fabric-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
        <!-- 12 -->
        <div class="subcategory-product-card">
            <img src="images/sealing-tape.png" alt="Лента для герметизации">
            <h3>Лента Для Герметизации</h3>
            <p>Длина: 14 м</p>
            <div class="price">1 500 000 ₽</div>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="id" value="sealing_tape_12">
                <input type="hidden" name="name" value="Лента Для Герметизации">
                <input type="hidden" name="price" value="1500000">
                <input type="hidden" name="image" value="images/sealing-tape.png">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>
        </div>
    </div>

    <div class="popular-products-section">
        <h2>Популярные товары</h2>
        <div class="popular-products-grid">
            <!-- 1 -->
            <div class="popular-product-card">
                <img src="images/monolit-tape.png" alt="Монолит лента">
                <h3>Монолит</h3>
                <p>Армированная клейкая лента МОНОЛИТ серия /24</p>
                <div class="price">814 ₽</div>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="id" value="monolit_tape_pop1">
                    <input type="hidden" name="name" value="Монолит (Армированная лента)">
                    <input type="hidden" name="price" value="814">
                    <input type="hidden" name="image" value="images/monolit-tape.png">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-cart">В корзину</button>
                </form>
            </div>
            <!-- 2 -->
            <div class="popular-product-card">
                <img src="images/electrode-rs48.png" alt="Электроды RS-48/16">
                <h3>Сварочные электроды RS-48/16</h3>
                <p>(для углеродистых и низкоуглеродистых сталей)</p>
                <div class="price">243 ₽</div>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="id" value="electrode_rs48_pop2">
                    <input type="hidden" name="name" value="Сварочные электроды RS-48/16">
                    <input type="hidden" name="price" value="243">
                    <input type="hidden" name="image" value="images/electrode-rs48.png">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-cart">В корзину</button>
                </form>
            </div>
            <!-- 3 -->
            <div class="popular-product-card">
                <img src="images/electrode-s46.png" alt="Электроды S-46">
                <h3>Сварочные электроды S-46 (E6/13)</h3>
                <p>(для низкоуглеродистых и низкоуглеродистых сталей)</p>
                <div class="price">247 ₽</div>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="id" value="electrode_s46_pop3">
                    <input type="hidden" name="name" value="Сварочные электроды S-46 (E6/13)">
                    <input type="hidden" name="price" value="247">
                    <input type="hidden" name="image" value="images/electrode-s46.png">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-cart">В корзину</button>
                </form>
            </div>
            <!-- 4 -->
            <div class="popular-product-card">
                <img src="images/electrode-s4615.png" alt="Электроды S-46,15">
                <h3>СВАРОЧНЫЕ ЭЛЕКТРОДЫ S-46,15 (UNIVERSAL)</h3>
                <div class="price">254 ₽</div>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="id" value="electrode_s4615_pop4">
                    <input type="hidden" name="name" value="Сварочные электроды S-46,15 UNIVERSAL">
                    <input type="hidden" name="price" value="254">
                    <input type="hidden" name="image" value="images/electrode-s4615.png">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-cart">В корзину</button>
                </form>
            </div>
            <!-- 5 -->
            <div class="popular-product-card">
                <img src="images/epoxy-glue.png" alt="Эпоксидный клей">
                <h3>Эпоксидный клей "СКАНДА" "3 минуты"</h3>
                <p>(смешанное покрытие) S-36, из штука</p>
                <div class="price">99 ₽</div>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="id" value="epoxy_glue_pop5">
                    <input type="hidden" name="name" value="Эпоксидный клей СКАНДА 3 минуты">
                    <input type="hidden" name="price" value="99">
                    <input type="hidden" name="image" value="images/epoxy-glue.png">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-cart">В корзину</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>