<?php require '../header.php'; ?>
<main class="about">
    <section class="page__breadcrumbs text_fz14">
        <div class="container">
            <div class="page__breadcrumbs-wrap">
                <a href="/" class="text_gray-dark">Главная</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <span>О компании</span>
            </div>
        </div>
    </section>
    <section class="about__promo page__block pt0">
        <div class="container">
            <h1 class="page__title">О компании</h1>
            <div class="about__promo-wrap text_gray-dark">
                <div class="about__promo-col">
                    <span class="text_black">Филиал</span>
                    г. Санкт-Петербург, Софийская ул, д. 60 литера АЯ, офис 404-3 помещ. 11-н
                    <div class="about__promo-links">
                        <a href="tel:+79215604647">
                            <img src="<?=IMAGES?>icons/phone.svg" alt="Телефон">
                            +7 (921) 560-46-47
                        </a>
                        <a href="mailto:frutlife.ooo@mail.ru">
                            <img src="<?=IMAGES?>icons/email.svg" alt="E-mail">
                            frutlife.ooo@mail.ru
                        </a>
                        <span>
                            <img src="<?=IMAGES?>icons/time.svg" alt="График">
                            пн - пт: 9:00 - 18:00; сб - вс: выходные
                        </span>
                    </div>
                </div>
                <div class="default-text">
                    <p>Добро пожаловать в Фрутлайф – место, где страсть к натуральным продуктам встречается с заботой о вашем здоровье и благополучии. Мы верим, что правильное питание должно быть не только полезным, но и невероятно вкусным, а природа щедро дарит нам всё необходимое для этого.</p>
                    <p>Наша Миссия: <br>Наша главная миссия – предоставить вам доступ к самым высококачественным орехам и сухофруктам со всего мира. Мы стремимся вдохновлять вас на здоровый образ жизни, предлагая натуральные продукты, которые заряжают энергией, насыщают организм витаминами и дарят истинное удовольствие от каждого кусочка. Мы убеждены, что инвестиции в собственное здоровье начинаются с выбора правильных продуктов, и мы здесь, чтобы сделать этот выбор легким и приятным.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="about__map page__block">
        <div class="container">
            <div class="about__map-wrap" id="about-map"></div>
        </div>
    </section>
    <section class="about__banner page__block pb100">
        <div class="about__banner-wrap">
            <img src="<?=IMAGES?>about-banner.jpg" alt="banner" class="img_bg">
            <div class="container">
                <div class="about__banner-text">
                    <h2>Остались вопросы?</h2>
                    <span>Свяжитесь с нами по телефону или заполните форму.</span>
                    <a href="tel:+79215604647">
                        <img src="<?=IMAGES?>icons/phone.svg" alt="">
                        +7 (921) 560-46-47
                    </a>
                    <button class="btn big black text_fz18">
                        <span>Задать вопрос</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <script src="https://api-maps.yandex.ru/2.1/?apikey=5727f775-e56b-498e-bb2a-a48a1702a7f7&lang=ru_RU"></script>
    <script>
        ymaps.ready(function () {
            var aboutMap = new ymaps.Map('about-map', {
                center: [59.859501, 30.424403],
                zoom: 17
            }, {
                searchControlProvider: 'yandex#search'
            });

            aboutMapPlacemark = new ymaps.Placemark([59.859501, 30.424403], {
                hintContent: 'г. Санкт-Петербург, Софийская ул, д. 60 литера АЯ, офис 404-3 помещ. 11-н',
            });

            aboutMap.geoObjects.add(aboutMapPlacemark);
        });
    </script>
</main>
<?php require '../footer.php'; ?>