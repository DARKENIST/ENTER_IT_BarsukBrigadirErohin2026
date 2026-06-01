<?php



$webhook = 'https://your-domain.bitrix24.ru/rest/1/your_webhook_code/'; // замените на свой

// 1. Функция вызова REST API
function call($method, $params = []) {
    global $webhook;
    $url = $webhook . $method . '.json';
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($curl);
    curl_close($curl);
    return json_decode($response, true);
}

// 2. Вспомогательная функция для загрузки картинки по URL
function uploadPicture($url, $productId) {
    // Скачиваем файл во временный каталог
    $tmp = tempnam(sys_get_temp_dir(), 'bitrix');
    $data = file_get_contents($url);
    if ($data === false) return null;
    file_put_contents($tmp, $data);
    
    // Загружаем в Битрикс24
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $tmp);
    finfo_close($finfo);
    $ext = explode('/', $mime)[1] ?? 'png';
    
    $fileContent = curl_file_create($tmp, $mime, 'image.' . $ext);
    $result = call('disk.storage.upload', [
        'id' => $productId, // ID товара (поле "диск" привяжется позже)
        'file' => $fileContent
    ]);
    unlink($tmp);
    return $result['result']['ID'] ?? null;
}

// 3. Импорт разделов (категорий)
$categories = [
    ['name' => 'Электроинструмент', 'code' => 'elektro'],
    ['name' => 'Бензоинструмент', 'code' => 'benz'],
    ['name' => 'Расходные материалы', 'code' => 'rashod']
];

$sectionMap = []; // id в Битрикс -> наш ID
foreach ($categories as $cat) {
    $result = call('catalog.section.add', [
        'fields' => [
            'IBLOCK_ID' => 0, // 0 означает каталог товаров по умолчанию
            'NAME' => $cat['name'],
            'CODE' => $cat['code']
        ]
    ]);
    if (isset($result['result'])) {
        $sectionMap[$cat['code']] = $result['result'];
        echo "Раздел '{$cat['name']}' создан, ID = {$result['result']}\n";
    } else {
        echo "Ошибка создания раздела '{$cat['name']}': " . print_r($result, true) . "\n";
    }
}

// 4. Создание свойства "Бренд" (список), если ещё не существует
$brandPropertyId = null;
// Проверяем существующие свойства каталога
$props = call('catalog.product.property.list', ['filter' => ['CODE' => 'BRAND']]);
if ($props['result']['items']) {
    $brandPropertyId = $props['result']['items'][0]['ID'];
} else {
    $result = call('catalog.product.property.add', [
        'fields' => [
            'IBLOCK_ID' => 0,
            'NAME' => 'Бренд',
            'CODE' => 'BRAND',
            'TYPE' => 'L', // список
            'MULTIPLE' => 'N'
        ]
    ]);
    if ($result['result']) {
        $brandPropertyId = $result['result'];
        echo "Свойство 'Бренд' создано, ID = $brandPropertyId\n";
    } else {
        echo "Ошибка создания свойства Бренд: " . print_r($result, true) . "\n";
    }
}
// Если свойство создано, добавим значения списка (сами бренды)
$brandsList = ['Metabo', 'Husqvarna', 'Avista', 'Bosch', 'Oregon'];
if ($brandPropertyId) {
    foreach ($brandsList as $brand) {
        call('catalog.product.property.enum.add', [
            'id' => $brandPropertyId,
            'fields' => ['VALUE' => $brand]
        ]);
    }
}

// 5. Товары (массив данных)
$products = [
    [
        'sku' => 'MET-DD-123',
        'name' => 'Дрель-шуруповерт METABO PowerMaxx BS Basic',
        'price' => 7999,
        'quantity' => 15,
        'brand' => 'Metabo',
        'category_code' => 'elektro',
        'description' => 'Аккумуляторная дрель-шуруповёрт, 2x2,0 Ач, кейс, ЗУ LC 40',
        'picture_url' => 'https://example.com/images/drill.jpg'
    ],
    [
        'sku' => 'HUS-450',
        'name' => 'Бензопила Husqvarna 450',
        'price' => 32999,
        'quantity' => 7,
        'brand' => 'Husqvarna',
        'category_code' => 'benz',
        'description' => 'Профессиональная бензопила, шина 45 см',
        'picture_url' => 'https://example.com/images/husqvarna450.jpg'
    ],
    // добавьте остальные товары...
];

foreach ($products as $prod) {
    // Получаем ID раздела
    $sectionId = $sectionMap[$prod['category_code']] ?? 0;
    
    // 5.1 Создание товара
    $result = call('catalog.product.add', [
        'fields' => [
            'NAME' => $prod['name'],
            'CODE' => $prod['sku'],
            'ACTIVE' => 'Y',
            'SECTION_ID' => $sectionId,
            'PRICE' => $prod['price'],
            'CURRENCY' => 'RUB',
            'QUANTITY' => $prod['quantity'],
            'DESCRIPTION' => $prod['description'],
            'DESCRIPTION_TYPE' => 'text'
        ]
    ]);
    if (!$result['result']) {
        echo "Ошибка добавления товара {$prod['name']}: " . print_r($result, true) . "\n";
        continue;
    }
    $productId = $result['result'];
    echo "Товар '{$prod['name']}' добавлен, ID = $productId\n";
    
    // 5.2 Установка свойства "Бренд"
    if ($brandPropertyId && $prod['brand']) {
        // Найдём ID значения "Бренд"
        $enumList = call('catalog.product.property.enum.list', ['propertyId' => $brandPropertyId]);
        $brandEnumId = null;
        foreach ($enumList['result']['items'] as $enum) {
            if ($enum['VALUE'] === $prod['brand']) {
                $brandEnumId = $enum['ID'];
                break;
            }
        }
        if ($brandEnumId) {
            call('catalog.product.update', [
                'id' => $productId,
                'fields' => [
                    'PROPERTY_' . $brandPropertyId => $brandEnumId
                ]
            ]);
        }
    }
    
    // 5.3 Загрузка картинки (если указана)
    if (!empty($prod['picture_url'])) {
        $imageId = uploadPicture($prod['picture_url'], $productId);
        if ($imageId) {
            call('catalog.product.update', [
                'id' => $productId,
                'fields' => [
                    'PREVIEW_PICTURE' => $imageId
                ]
            ]);
            echo "  Картинка загружена для товара {$prod['name']}\n";
        }
    }
}

// 6. Создание инфоблока для новостей и импорт новостей
$iblockResult = call('iblock.type.add', ['fields' => ['ID' => 'news', 'SECTIONS' => 'Y']]);
if (!$iblockResult['error']) {
    $iblock = call('iblock.add', [
        'fields' => [
            'NAME' => 'Новости магазина',
            'CODE' => 'news',
            'IBLOCK_TYPE_ID' => 'news',
            'ACTIVE' => 'Y',
            'SITE_ID' => 's1'
        ]
    ]);
    $iblockId = $iblock['result'];
    echo "Инфоблок новостей создан, ID = $iblockId\n";
    
    $newsItems = [
        [
            'name' => 'Клейкие ленты для ремонта',
            'preview' => 'Вы решились на такое захватывающее занятие как ремонт...',
            'detail' => 'Полный текст статьи о клейких лентах...',
            'picture' => 'https://example.com/news1.jpg'
        ],
        // другие новости
    ];
    foreach ($newsItems as $news) {
        $result = call('iblock.element.add', [
            'fields' => [
                'IBLOCK_ID' => $iblockId,
                'NAME' => $news['name'],
                'PREVIEW_TEXT' => $news['preview'],
                'DETAIL_TEXT' => $news['detail'],
                'ACTIVE' => 'Y'
            ]
        ]);
        if ($result['result']) {
            echo "Новость '{$news['name']}' добавлена, ID = {$result['result']}\n";
        }
    }
} else {
    echo "Не удалось создать тип инфоблока для новостей\n";
}

echo "Импорт завершён.\n";