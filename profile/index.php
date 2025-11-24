<?php 
    require '../header.php'; 

    $block = $_GET['block'] ?? 'orders';
?>
<main class="profile">
    <section class="page__breadcrumbs text_fz14">
        <div class="container">
            <div class="page__breadcrumbs-wrap">
                <a href="/" class="text_gray-dark">Главная</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <span>Личный кабинет</span>
            </div>
        </div>
    </section>
    <section class="profile__content page__block pb100">
        <div class="container">
            <h1 class="page__title">Мои данные</h1>
            <div class="how__content-wrap">
                <div class="how__content-nav">
                    <a href="/profile/?block=orders" class="no-hover<?=$block == 'orders' ? ' active' : ''?>">
                        <img src="<?=IMAGES?>icons/orders.svg" alt="">
                        <span>Заказы</span>
                    </a>
                    <a href="/profile/?block=settings" class="no-hover<?=$block == 'settings' ? ' active' : ''?>">
                        <img src="<?=IMAGES?>icons/user.svg" alt="">
                        <span>Мои данные</span>
                    </a>
                    <a href="/profile/?block=discount" class="no-hover<?=$block == 'discount' ? ' active' : ''?>">
                        <img src="<?=IMAGES?>icons/discount.svg" alt="">
                        <span>Накопительная скидка</span>
                    </a>
                </div>
                <div class="how__content-blocks">
                    <?php if ($block == 'orders') : ?>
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
                            <div class="profile__orders-item">
                                <div class="order-top page__block-title">
                                    <div class="order-top-images">
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview1.jpg" alt="" class="img_bg">
                                        </a>
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview2.jpg" alt="" class="img_bg">
                                        </a>
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview3.jpg" alt="" class="img_bg">
                                        </a>
                                    </div>
                                    <div class="order-top-descr">
                                        <span class="text_fz18 text_fw600">
                                            Заказ № 34434
                                        </span>
                                        <span class="text_fz14">
                                            1 товар
                                        </span>
                                        <span>
                                            Доставка по адресу: г. Санкт-Петербург, ул. Московская, д. 12, кв. 54
                                        </span>
                                    </div>
                                    <div class="order-top-price text_fz24 text_fw600">
                                        1 400 ₽
                                    </div>
                                </div>
                                <div class="order-status page__block-title">
                                    <div class="order-status-title text_fz18 text_fw600">
                                        Статус заказа
                                    </div>
                                    <div class="order-status-wrap">
                                        <div class="order-status-item active">
                                            <span class="dot"></span>
                                            <span>Заказ доставлен</span>
                                        </div>
                                        <div class="order-status-item">
                                            <span class="dot"></span>
                                            <span>Доставка 12.09.2023</span>
                                        </div>
                                        <div class="order-status-item">
                                            <span class="dot"></span>
                                            <span>Заказ подтверждён</span>
                                        </div>
                                        <div class="order-status-item">
                                            <span class="dot"></span>
                                            <span>Заказ оформлен</span>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn big white text_fz18">
                                    <span>Вернуть заказ</span>
                                </button>
                            </div>
                            <div class="profile__orders-item">
                                <div class="order-top page__block-title">
                                    <div class="order-top-images">
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview1.jpg" alt="" class="img_bg">
                                        </a>
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview2.jpg" alt="" class="img_bg">
                                        </a>
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview3.jpg" alt="" class="img_bg">
                                        </a>
                                        <a href="/catalog/section/product/">
                                            <img src="<?=IMAGES?>catalog-preview4.jpg" alt="" class="img_bg">
                                        </a>
                                    </div>
                                    <div class="order-top-descr">
                                        <span class="text_fz18 text_fw600">
                                            Заказ № 25567
                                        </span>
                                        <span class="text_fz14">
                                            4 товара
                                        </span>
                                        <span>
                                            Самовывоз:
                                            г. Санкт-Петербург, Невский проспект, 35
                                        </span>
                                    </div>
                                    <div class="order-top-price text_fz24 text_fw600">
                                        1 400 ₽
                                    </div>
                                </div>
                                <div class="order-status">
                                    <div class="order-status-title text_fz18 text_fw600">
                                        Статус заказа
                                    </div>
                                    <div class="order-status-wrap">
                                        <div class="order-status-item active">
                                            <span class="dot"></span>
                                            <span>Заказ получен</span>
                                        </div>
                                        <div class="order-status-item">
                                            <span class="dot"></span>
                                            <span>Ожидает в пункте выдачи с 10.07.2023</span>
                                        </div>
                                        <div class="order-status-item">
                                            <span class="dot"></span>
                                            <span>Заказ подтверждён</span>
                                        </div>
                                        <div class="order-status-item">
                                            <span class="dot"></span>
                                            <span>Заказ оформлен</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php elseif ($block == 'settings') : ?>
                        <form action="" class="form profile__settings">
                            <div class="form-group">
                                <h2 class="form-title">Контактные данные</h2>
                                <label class="form-label">
                                    <span>Фамилия</span>
                                    <input type="text" name="" value="Иванов" required>
                                </label>
                                <label class="form-label">
                                    <span>Имя</span>
                                    <input type="text" name="" value="Андрей" required>
                                </label>
                                <label class="form-label">
                                    <span>Номер телефона</span>
                                    <input type="tel" name="" value="+7 (123) 456-78-90" required>
                                </label>
                                <label class="form-label">
                                    <span>E-mail</span>
                                    <input type="email" name="" value="andrey.iv@mail.ru" required>
                                </label>
                            </div>
                            <div class="form-group">
                                <h2 class="form-title">Адрес доставки</h2>
                                <label class="form-label">
                                    <span>Город</span>
                                    <input type="text" name="" value="Санкт-Петербург">
                                </label>
                                <label class="form-label">
                                    <span>Улица</span>
                                    <input type="text" name="" value="ул. Московская">
                                </label>
                                <div class="form-row">
                                    <label class="form-label">
                                        <span>Дом</span>
                                        <input type="text" name="" value="12">
                                    </label>
                                    <label class="form-label">
                                        <span>Квартира</span>
                                        <input type="text" name="" value="54">
                                    </label>
                                </div>
                                <label class="form-label">
                                    <span>Комментарий</span>
                                    <input type="text" name="" value="1 подъезд, 5 этаж">
                                </label>
                            </div>
                            <div class="form-group">
                                <div class="form-label">
                                    <button class="btn white big text_fz18">
                                        <span>Редактировать даные</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                     <?php elseif ($block == 'discount') : ?>
                        <div class="profile__cards">
                            <h2 class="page__block-title">
                                Ваша скидка
                            </h2>
                            <div class="profile__cards-used">
                                <?php
                                    $curr = 11800;
                                    $max = 20000;

                                    $perc = $curr / ($max / 100);
                                ?>
                                <div class="card-image text_white">
                                    <img src="<?=IMAGES?>discount-card2.jpg" alt="" class="img_bg">
                                    <strong class="text_fz32">3%</strong>
                                    <span>При сумме покупок от 10 000 ₽</span>
                                </div>
                                <div class="card-progress text_fz14">
                                    <div class="card-progress-line">
                                        <span style="width: <?=$perc?>%;"></span>
                                    </div>
                                    <div class="card-progress-nums">
                                        <span><?=number_format($curr, 0, '', ' ')?> ₽</span>
                                        <span><?=number_format($max, 0, '', ' ')?> ₽</span>
                                    </div>
                                </div>
                            </div>
                            <div class="profile__cards-descr default-text page__block">
                                <p>В магазине ООО «Фрутлайф» действует накопительная система скидок на весь ассортимент. Для получения скидки необходимо зарегистрироваться на сайте и совершать заказы онлайн. <br>Скидка автоматически применяется и привязывается к вашей учётной записи.</p>
                            </div>
                            <div class="profile__cards-list">
                                <div class="card-item">
                                    <div class="card-item-image">
                                        <img src="<?=IMAGES?>discount-card1.jpg" alt="" class="img_bg">
                                        <span class="text_fz24">1,5%</span>
                                    </div>
                                    <span>При&nbsp;сумме покупок от&nbsp;1&nbsp;000&nbsp;₽</span>
                                </div>
                                <div class="card-item">
                                    <div class="card-item-image">
                                        <img src="<?=IMAGES?>discount-card2.jpg" alt="" class="img_bg">
                                        <span class="text_fz24">3%</span>
                                    </div>
                                    <span>При&nbsp;сумме покупок от&nbsp;10&nbsp;000&nbsp;₽</span>
                                </div>
                                <div class="card-item">
                                    <div class="card-item-image">
                                        <img src="<?=IMAGES?>discount-card3.jpg" alt="" class="img_bg">
                                        <span class="text_fz24">5%</span>
                                    </div>
                                    <span>При&nbsp;сумме покупок от&nbsp;20&nbsp;000&nbsp;₽</span>
                                </div>
                                <div class="card-item">
                                    <div class="card-item-image">
                                        <img src="<?=IMAGES?>discount-card4.jpg" alt="" class="img_bg">
                                        <span class="text_fz24">10%</span>
                                    </div>
                                    <span>При&nbsp;сумме покупок от&nbsp;100&nbsp;000&nbsp;₽</span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require '../footer.php'; ?>