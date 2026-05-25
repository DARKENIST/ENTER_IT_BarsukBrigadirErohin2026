<?php
$title = 'Каталог товаров';
include 'includes/header.php';
?>

<div class="catalog-page">
    <div class="catalog-sidebar">
        <h2>Каталог товаров</h2>
        <ul class="catalog-menu">
            <li><a href="subcategory.php?section=abraziv" class="active">АБРАЗИВНЫЙ И РЕЖУЩИЙ ИНСТРУМЕНТ</a></li>
            <li><a href="subcategory.php?section=cleaning">КЛИНИНГ</a></li>
            <li><a href="subcategory.php?section=spareparts">РАСХОДКА И ЗАПЧАСТИ</a></li>
            <li><a href="subcategory.php?section=repair">РЕМОНТ И ЗАКЛЕЙКА</a></li>
            <li><a href="subcategory.php?section=handtools">РУЧНОЙ ИНСТРУМЕНТ</a></li>
            <li><a href="subcategory.php?section=garden">САД И ДАЧА</a></li>
            <li><a href="subcategory.php?section=machines">СТАНКИ</a></li>
            <li><a href="subcategory.php?section=construction">СТРОИТЕЛЬНАЯ И ДОРОЖНАЯ ТЕХНИКА</a></li>
            <li><a href="subcategory.php?section=household">ХОЗТОВАРЬ</a></li>
            <li><a href="subcategory.php?section=electro">ЭЛЕКТРОИНСТРУМЕНТЫ</a></li>
        </ul>
    </div>
    <div class="catalog-content">
        <div class="category-group">
            <h3>Тип лент</h3>
            <ul class="subcategory-list">
                <li><a href="subcategory.php?type=acrylic">Двусторонняя лента на акриловой основе <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=thermal">Для защиты термоизоляции <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=reinforced">Лента армированная <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=silk">Лента двусторонняя на "шёлковой" бумаге <span class="count">102</span> ></a></li>
            </ul>
        </div>
        <div class="category-group">
            <h3>Армированные ленты</h3>
            <ul class="subcategory-list">
                <li><a href="subcategory.php?type=acrylic_arm">Двусторонняя лента на акриловой основе <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=thermal_arm">Для защиты термоизоляции <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=reinforced_arm">Лента армированная <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=silk_arm">Лента двусторонняя на "шёлковой" бумаге <span class="count">102</span> ></a></li>
            </ul>
        </div>
        <div class="category-group">
            <h3>Ленты для защиты</h3>
            <ul class="subcategory-list">
                <li><a href="subcategory.php?type=protective_acrylic">Двусторонняя лента на акриловой основе <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=protective_thermal">Для защиты термоизоляции <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=protective_reinforced">Лента армированная <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=protective_silk">Лента двусторонняя на "шёлковой" бумаге <span class="count">102</span> ></a></li>
            </ul>
        </div>
        <div class="category-group">
            <h3>Ленты для герметизации</h3>
            <ul class="subcategory-list">
                <li><a href="subcategory.php?type=sealing_acrylic">Двусторонняя лента на акриловой основе <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=sealing_thermal">Для защиты термоизоляции <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=sealing_reinforced">Лента армированная <span class="count">102</span> ></a></li>
                <li><a href="subcategory.php?type=sealing_silk">Лента двусторонняя на "шёлковой" бумаге <span class="count">102</span> ></a></li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>