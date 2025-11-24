<?php 
    require '../../../header.php'; 

    global $cards;
?>
<main class="order">
    <section class="page__breadcrumbs text_fz14">
        <div class="container">
            <div class="page__breadcrumbs-wrap">
                <a href="/" class="text_gray-dark">Главная</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <a href="/cart/" class="text_gray-dark">Корзина</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <a href="/cart/order/" class="text_gray-dark">Оформление заказа</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <span>Подтверждение заказа</span>
            </div>
        </div>
    </section>
    <section class="cart__top">
        <div class="container">
            <h1 class="page__title">Заказ оформлен!</h1>
        </div>
    </section>
    <section class="cart__content page__block pt0">
        <div class="container">
            <div class="cart__content-wrap">
                <div class="cart__content-body">
                    <div class="order__result page__block-title">
                        Дождитесь звонка оператора для подтверждения заказа
                    </div>
                    <div class="profile__orders">
                        <div class="profile__orders-item">
                            <div class="order-top page__block-title">
                                <div class="order-top-images">
                                    <a href="/catalog/section/product/">
                                        <img src="<?=IMAGES?>catalog-preview1.jpg" alt="" class="img_bg">
                                    </a>
                                    <a href="/catalog/section/product/">
                                        <img src="<?=IMAGES?>catalog-preview2.jpg" alt="" class="img_bg">
                                    </a>
                                </div>
                                <div class="order-top-descr">
                                    <span class="text_fz18 text_fw600">
                                        Заказ № 123456
                                    </span>
                                    <span class="text_fz14">
                                        1 товар
                                    </span>
                                    <span>
                                        Доставка по адресу: г. Санкт-Петербург, ул. Московская, д. 12, кв. 54
                                    </span>
                                </div>
                                <div class="order-top-price text_fz24 text_fw600">
                                    1 900 ₽
                                </div>
                            </div>
                            <div class="order-status page__block-title">
                                <div class="order-status-title text_fz18 text_fw600">
                                    Статус заказа
                                </div>
                                <div class="order-status-wrap">
                                    <div class="order-status-item">
                                        <span class="dot"></span>
                                        <span>Заказ оформлен</span>
                                    </div>
                                </div>
                            </div>
                            <button class="btn big white text_fz18">
                                <span>Отменить заказ</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="cart__content-side">
                    <div class="how__content-nav">
                        <h2 class="nav-item">Часто задаваемые вопросы</h2>
                        <a href="/how/?block=payment" class="no-hover">
                            <span>Как купить?</span>
                        </a>
                        <a href="/how/?block=delivery" class="no-hover">
                            <span>О доставке</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="order__next page__block">
        <div class="container">
            <div class="order__next-text">
                <h3 class="page__block-title">Хотите продолжить покупки?</h3>
                <a href="/catalog/" class="btn big text_fz18">
                    <span>Перейти в каталог</span>
                </a>
            </div>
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
<?php require '../../../footer.php'; ?>