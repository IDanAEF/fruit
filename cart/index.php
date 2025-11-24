<?php 
    require '../header.php'; 

    global $cards;

    $block = $_GET['block'] ?? 'fill';
?>
<main class="cart">
    <section class="page__breadcrumbs text_fz14">
        <div class="container">
            <div class="page__breadcrumbs-wrap">
                <a href="/" class="text_gray-dark">Главная</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <span>Корзина</span>
            </div>
        </div>
    </section>
    <section class="cart__top">
        <div class="container">
            <h1 class="page__title">Корзина</h1>
        </div>
    </section>
    <section class="cart__content page__block">
        <div class="container">
            <?php if ($block == 'empty') : ?>
                <div class="cart__content-empty text_center">
                    <img src="<?=IMAGES?>cart-empty.png" alt="">
                    <span class="text_fz18 text_fw600">Добавляйте в корзину товары и совершайте покупки</span>
                    <a href="/catalog/" class="btn big text_fz18">
                        <span>Перейти в каталог</span>
                    </a>
                </div>
            <?php elseif ($block == 'fill') : ?>
                <div class="cart__content-wrap">
                    <div class="cart__content-body">
                        <div class="cart-list">
                            <article class="cart-item">
                                <div class="cart-item-left">
                                    <!-- <div class="checkboxes">
                                        <label class="checkboxes-item">
                                            <input type="checkbox" name="" required>
                                            <div class="box"></div>
                                        </label>
                                    </div> -->
                                    <a href="/catalog/section/product/" class="cart-item-image">
                                        <img src="<?=IMAGES?>product-detail1.jpg" alt="" class="img_bg">
                                    </a>
                                    <div class="cart-item-name">
                                        <a href="" class="text_fz18 text_fw600">
                                            Грецкий орех (ядро), Лучи природы
                                        </a>
                                        <span class="text_fz14">артикул 123443</span>
                                    </div>
                                </div>
                                <div class="cart-item-right">
                                    <div class="cart-item-price">
                                        <span class="text_fz24">1 900 ₽</span>
                                        <div class="counter">
                                            <span class="decrease"></span>
                                            <input type="text" name="" class="num" value="1">
                                            <span class="increase"></span>
                                        </div>
                                    </div>
                                    <div class="cart-item-btns">
                                        <span class="favorite">
                                            <img src="<?=IMAGES?>icons/favorite.svg" alt="">
                                        </span>
                                        <span class="delete">
                                            <img src="<?=IMAGES?>icons/delete.svg" alt="">
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    <div class="cart__content-side">
                        <div class="cart__content-side-wrap">
                            <h2>Сумма заказа</h2>
                            <div class="side-points">
                                <span>
                                    <span>1 товар на сумму</span>
                                    <span>1 900 ₽</span>
                                </span>
                                <span>
                                    <span>Скидка магазина</span>
                                    <span class="text_color">10%</span>
                                </span>
                                <span>
                                    <span>Итого</span>
                                    <span class="text_fz24 text_fw600">1 710 ₽</span>
                                </span>
                            </div>
                            <label class="form-label">
                                <input type="text" name="" placeholder="Введите промокод">
                            </label>
                            <a href="/cart/order/" class="btn big text_fz18">
                                <span>Перейти к оформлению</span>
                            </a>
                            <span class="text_gray-dark">
                                Без учёта стоимости доставки
                            </span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <section class="home__catalog page__block pb100">
        <div class="container">
            <h2 class="page__block-title">Может пригодиться</h2>
            <div class="home__catalog-cards">
                <?php
                    foreach($cards as $cardKey => $card) {
                        getCatalogCard($card, $cardKey);
                    }
                ?>
            </div>
        </div>
    </section>
</main>
<?php require '../footer.php'; ?>