<?php
    require 'functions.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ФрутЛайф</title>

    <link rel="stylesheet" href="/assets/css/fancybox.css">
    <link rel="stylesheet" href="/assets/css/style.min.css">
    <link rel="stylesheet" href="/custom.css">

    <link rel="icon" href="<?=IMAGES?>favicon.png">
    <link rel="apple-touch-icon" href="<?=IMAGES?>favicon.png">
    <meta name="msapplication-TileImage" content="<?=IMAGES?>favicon.png">
</head>
<body>
    <div class="page-wrap">
        <header class="header">
            <div class="header__top">
                <div class="container">
                    <a href="/" class="header__logo">
                        <img src="<?=IMAGES?>logo.png" alt="ФрутЛайф">
                    </a>
                    <nav class="header__nav text_fz14">
                        <ul>
                            <li><a href="/catalog/">Каталог</a></li>
                            <li><a href="/how/">Как заказать</a></li>
                            <li><a href="/profile/?block=discount">Накопительная скидка</a></li>
                            <li><a href="/about/">О магазине</a></li>
                        </ul>
                    </nav>
                    <div class="header__right">
                        <span>
                            <img src="<?=IMAGES?>icons/map.svg" alt="Город">
                            Санкт-Петербург
                        </span>
                        <a href="tel:+79215604647">
                            <img src="<?=IMAGES?>icons/phone.svg" alt="Телефон">
                            <span>+7 (921) 560-46-47</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="header__bott">
                <div class="container">
                    <div class="header__bott-menu">
                        <button class="btn body-click-target">
                            <img src="<?=IMAGES?>icons/catalog.svg" alt="Каталог" class="open">
                            <img src="<?=IMAGES?>icons/close.svg" alt="Зыкрыть" class="close">
                            <span>Каталог</span>
                        </button>
                        <div class="btn-menu body-click-content">
                            <a href="/catalog/section/">
                                <img src="<?=IMAGES?>icons/percent.svg" alt="Специальные предложения">
                                Специальные предложения
                            </a>
                            <a href="/catalog/section/">Орехи</a>
                            <a href="/catalog/section/">Сухофрукты</a>
                            <a href="/catalog/section/">Цукаты</a>
                            <a href="/catalog/section/">Подарки</a>
                        </div>
                    </div>
                    <form action="" class="form" method="GET">
                        <label class="form-label with-btn">
                            <input type="text" name="" placeholder="Например, фундук" required>
                            <button>
                                <img src="<?=IMAGES?>icons/loop.svg" alt="Поиск">
                            </button>
                        </label>
                    </form>
                    <div class="header__links">
                        <a href="/cart/">
                            <img src="<?=IMAGES?>icons/cart.svg" alt="Корзина">
                            <span>Корзина</span>
                        </a>
                        <a href="/profile/">
                            <img src="<?=IMAGES?>icons/user.svg" alt="Вход">
                            <span>Вход</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>