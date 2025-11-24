<?php
    define('IMAGES', '/assets/images/');
    define('CLEAR_PATH', preg_replace('/\\?.*/', '', $_SERVER['REQUEST_URI']));
    define('HOME_URL', ($_SERVER['HTTPS'] == 'on' ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST']);

    global $cards;
    $cards = [
        [
            'name' => 'Курага', 'price' => '1 500 ₽', 'in' => true, 
            'rating' => 3, 'points' => '+ 500 баллов'
        ],
        [
            'name' => 'Чернослив', 'price' => '1 300 ₽', 'in' => true,
            'rating' => 4, 'points' => ''
        ],
        [
            'name' => 'Финики', 'price' => '1 600 ₽', 'in' => true,
            'rating' => 5, 'points' => '+ 500 баллов'
        ],
        [
            'name' => 'Урюк', 'price' => '1 400 ₽', 'in' => true,
            'rating' => 3, 'points' => '+ 500 баллов'
        ],
        [
            'name' => 'Персики сушеные', 'price' => '1 900 ₽', 'in' => false,
            'rating' => 4, 'points' => ''
        ],
        [
            'name' => 'Миндаль', 'price' => '2 200 ₽', 'in' => true,
            'rating' => 5, 'points' => '+ 500 баллов'
        ]
    ];

    // Преобразование обычной ссылки на видео VK|RuTube|YouTube в embed
    function getVideoData($link) {
        if (!$link) return '';

        $out = [
            'source' => 'youtube',
            'link' => $link
        ];

        if (strpos($link, 'youtube.com') !== false) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $link, $match);
            $out['id'] = $match[1];
        }

        if (strpos($link, 'vk.com') !== false && strpos($link, 'video_ext') === false) {
            $oid = preg_replace('/.*video(.*)_.*/', '$1', $link);
            $id = preg_replace('/.*video.*_(.*)/', '$1', $link);

            $out = [
                'source' => 'vk',
                'link' => 'https://vk.com/video_ext.php?oid='.$oid.'&id='.$id.'&hd=4',
                'id' => $id
            ];
        }

        if (strpos($link, 'rutube.ru') !== false && strpos($link, 'embed') === false) {
            $id = preg_replace('/.*video\/(.*)/', '$1', $link);

            $out = [
                'source' => 'rutube',
                'link' => 'https://rutube.ru/play/embed/'.$id,
                'id' => $id
            ];
        }

        return $out;
    }

    // Вывод текста без тэгов и двойных кавычек
    function getClearText($text) {
        return str_replace('"', '', strip_tags($text));
    }

    // Удаление тэга <p>
    function deleteP($text) {
        return str_replace(['<p>', '</p>'], '', $text);
    }

    // Вывод телефона для ссылки
    function getThinPhone($phone) {
        return str_replace(['(', ')', '-', ' '], '', $phone);
    }

    // Ввывод карточки товара
    function getCatalogCard($card, $cardKey) {
        ?>
        <article class="home__catalog-cards-item">
            <a href="/catalog/section/product/" class="image">
                <img src="<?=IMAGES?>catalog-preview<?=($cardKey + 1)?>.jpg" alt="<?=$card['name']?>" class="img_bg">
                <?php if ($card['points']) : ?>
                    <div class="image-points text_fz12 text_white">
                        <?=$card['points']?>
                    </div>
                <?php endif; ?>
                <div class="image-btns">
                    <span>
                        <img src="<?=IMAGES?>icons/favorite.svg" alt="Избранное">
                    </span>
                    <span>
                        <img src="<?=IMAGES?>icons/ranking.svg" alt="Сравнение">
                    </span>
                </div>
            </a>
            <div class="info">
                <div class="info-top text_fz12 text_gray-dark">
                    <div class="info-top-rating">
                        <img src="<?=IMAGES?>icons/rating-gray.svg" alt="rating-gray" class="gray">
                        <img src="<?=IMAGES?>icons/rating.svg" alt="rating" class="color" style="width: <?=($card['rating'] / (5 / 100))?>%;">
                    </div>
                    <span>Артикул</span>
                </div>
                <span class="info-in text_fz12">
                    <img src="<?=IMAGES?>icons/<?=$card['in'] ? 'in' : 'out'?>.svg" alt="Наличие">
                    <?=$card['in'] ? 'В наличии' : 'Под заказ'?>
                </span>
                <a href="/catalog/section/product/" class="info-name text_fz14">
                    <?=$card['name']?>
                </a>
                <div class="info-bott">
                    <span><?=$card['price']?></span>
                    <button class="btn text_fz14<?=!$card['in'] ? ' white' : ''?>">
                        <span><?=$card['in'] ? 'Купить' : 'Заказать'?></span>
                    </button>
                </div>
            </div>
        </article>
        <?php
    }
?>