<?php 
    require '../../../header.php'; 

    global $cards;

    $count = 8;
    $five = 6;
    $four = 2;

    $middle = ($five * 5 + $four * 4) / $count;
?>
<main class="product">
    <section class="page__breadcrumbs text_fz14">
        <div class="container">
            <div class="page__breadcrumbs-wrap">
                <a href="/" class="text_gray-dark">Главная</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <a href="/catalog/" class="text_gray-dark">Каталог</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <a href="/catalog/section/" class="text_gray-dark">Орехи</a>
                <img src="<?=IMAGES?>icons/dot.svg" alt="dot">
                <span>Грецкий орех (ядро), Лучи природы</span>
            </div>
        </div>
    </section>
    <section class="product__promo page__block pt0">
        <div class="container">
            <div class="product__promo-wrap">
                <div class="product__promo-images simple-tab-field">
                    <div class="product__promo-images-thumbs">
                        <span class="simple-tab-target active">
                            <img src="<?=IMAGES?>product-detail1.jpg" alt="" class="img_bg">
                        </span>
                        <span class="simple-tab-target">
                            <img src="<?=IMAGES?>product-detail2.jpg" alt="" class="img_bg">
                        </span>
                        <span class="simple-tab-target">
                            <img src="<?=IMAGES?>product-detail3.jpg" alt="" class="img_bg">
                        </span>
                        <span class="simple-tab-target">
                            <img src="<?=IMAGES?>product-detail4.jpg" alt="" class="img_bg">
                        </span>
                    </div>
                    <div class="product__promo-images-big">
                        <a href="<?=IMAGES?>product-detail1.jpg" class="simple-tab-content active" data-fancybox="product-detail">
                            <img src="<?=IMAGES?>product-detail1.jpg" alt="" class="img_bg">
                        </a>
                        <a href="<?=IMAGES?>product-detail2.jpg" class="simple-tab-content" data-fancybox="product-detail">
                            <img src="<?=IMAGES?>product-detail2.jpg" alt="" class="img_bg">
                        </a>
                        <a href="<?=IMAGES?>product-detail3.jpg" class="simple-tab-content" data-fancybox="product-detail">
                            <img src="<?=IMAGES?>product-detail3.jpg" alt="" class="img_bg">
                        </a>
                        <a href="<?=IMAGES?>product-detail4.jpg" class="simple-tab-content" data-fancybox="product-detail">
                            <img src="<?=IMAGES?>product-detail4.jpg" alt="" class="img_bg">
                        </a>
                    </div>
                </div>
                <div class="product__promo-info">
                    <div class="promo-title page__block pt0">
                        <h1>Грецкий орех (ядро), Лучи природы</h1>
                        <span class="text_fz14 text_gray-dark">
                            артикул 123443
                        </span>
                        <div class="promo-title-bott">
                            <div class="promo-title-rank">
                                <div class="info-top-rating">
                                    <img src="<?=IMAGES?>icons/rating-gray.svg" alt="rating-gray" class="gray">
                                    <img src="<?=IMAGES?>icons/rating.svg" alt="rating" class="color" style="width: 100%;">
                                </div>
                                <span>
                                    <span><?=number_format($middle, 1, '.', '')?></span> 
                                    <span class="text_gray-middle">|</span> 
                                    <span><?=$count?> отзывов</span>
                                </span>
                            </div>
                            <div class="promo-title-btns">
                                <span>
                                    <img src="<?=IMAGES?>icons/favorite.svg" alt="">
                                    В избранное
                                </span>
                                <span>
                                    <img src="<?=IMAGES?>icons/ranking.svg" alt="">
                                    Сравнить
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="promo-spec page__block pt0">
                        <h3>Спецификации</h3>
                        <div class="promo-spec-item">
                            <span>Упаковка</span>
                            <span>1 кг</span>
                        </div>
                        <div class="promo-spec-item">
                            <span>Производитель</span>
                            <span>Лучи природы</span>
                        </div>
                        <div class="promo-spec-item">
                            <span>Диетические свойства</span>
                            <span>Без сахара</span>
                        </div>
                        <div class="promo-spec-item">
                            <span>Обработка</span>
                            <span>Без добавок</span>
                        </div>
                    </div>
                    <div class="promo-view page__block pt0">
                        <h3>Обзор</h3>
                        <div class="default-text">
                            <p>Нежные, маслянистые ядра идеально спелого грецкого ореха. Ореховый вкус с пикантной горчинкой и упругая, чуть рассыпчатая текстура. </p>
                        </div>
                    </div>
                    <div class="promo-price page__block pt0">
                        <div class="promo-price-top">
                            <strong class="promo-price-res text_fz32">
                                1 900 ₽
                            </strong>
                            <div class="promo-price-perks">
                                <span>
                                    <img src="<?=IMAGES?>icons/in.svg" alt="">
                                    В наличии
                                </span>
                                <span>
                                    <img src="<?=IMAGES?>icons/chiper.svg" alt="">
                                    Нашли дешевле?
                                </span>
                            </div>
                        </div>
                        <button class="btn big text_fz18">
                            <span>Купить</span>
                        </button>
                    </div>
                    <div class="promo-valid text_fz14">
                        <img src="<?=IMAGES?>icons/price-valid.svg" alt="">
                        <span>Цена действительна только для интернет-магазина и может отличаться от цен в розничных магазинах</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="product__info page__block pt0">
        <div class="container simple-tab-field">
            <div class="product__info-tabs">
                <span class="simple-tab-target active">
                    Описание
                </span>
                <span class="simple-tab-target">
                    Характеристики
                </span>
                <span class="simple-tab-target" >
                    Отзывы
                </span>
                <span class="simple-tab-target">
                    Вопросы
                </span>
            </div>
            <div class="product__info-pages page__block pb0">
                <div class="product__info-item simple-tab-content active">
                    <h2 class="page__block-title">Описание</h2>
                    <div class="default-text">
                        Нежные, маслянистые ядра идеально спелого грецкого ореха. Ореховый вкус с пикантной горчинкой и упругая, чуть рассыпчатая текстура. Универсальный, сытный и полезный снек, и оригинальная добавка к первым и вторым блюдам, десертам и выпечке. Ядрами грецкого ореха можно нафаршировать сладкие перцы, курицу, приготовить с ними рулетики из печёных баклажанов или пряную фасоль.
                    </div>
                </div>
                <div class="product__info-item simple-tab-content">
                    <h2 class="page__block-title">Характеристики</h2>
                    <div class="char-table">
                        <div class="char-table-row">
                            <span>Упаковка</span>
                            <span>1 кг</span>
                        </div>
                        <div class="char-table-row">
                            <span>Назначение</span>
                            <span>Для ЗОЖ / фитнеса</span>
                        </div>
                        <div class="char-table-row">
                            <span>Производитель</span>
                            <span>Лучи здоровья</span>
                        </div>
                        <div class="char-table-row">
                            <span>Форма</span>
                            <span>Целые</span>
                        </div>
                        <div class="char-table-row">
                            <span>Диетические свойства</span>
                            <span>Без сахара</span>
                        </div>
                        <div class="char-table-row">
                            <span>Страна</span>
                            <span>Узбекистан</span>
                        </div>
                        <div class="char-table-row">
                            <span>Обработка</span>
                            <span>Без добавок</span>
                        </div>
                        <div class="char-table-row">
                            <span>Урожай</span>
                            <span>2024</span>
                        </div>
                    </div>
                </div>
                <div class="product__info-item simple-tab-content">
                    <h2 class="page__block-title">Отзывы</h2>
                    <div class="reviews-wrap">
                        <div class="faq-wrap">
                            <div class="faq-list page__block-title">
                                <div class="faq-list-item">
                                    <div class="info-top-rating">
                                        <img src="<?=IMAGES?>icons/rating-gray.svg" alt="rating-gray" class="gray">
                                        <img src="<?=IMAGES?>icons/rating.svg" alt="rating" class="color" style="width: 100%;">
                                    </div>
                                    <div class="author">
                                        <div class="author-avatar">
                                            <img src="<?=IMAGES?>faq-user1.jpg" alt="" class="img_bg">
                                        </div>
                                        <div class="author-name">
                                            <span>Анатолий</span>
                                            <span class="text_fz14 text_gray-dark">
                                                9 октября 2023
                                            </span>
                                        </div>
                                    </div>
                                    <div class="faq-list-item-text">
                                        Этот грецкий орех просто отличный! Вкусный и свежий.
                                    </div>
                                    <div class="reviews-rating">
                                        <div class="reviews-rating-dislike">
                                            <img src="<?=IMAGES?>icons/dislike.svg" alt="">
                                            <span>0</span>
                                        </div>
                                        <div class="reviews-rating-like">
                                            <img src="<?=IMAGES?>icons/like.svg" alt="">
                                            <span>5</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="faq-list-item">
                                    <div class="info-top-rating">
                                        <img src="<?=IMAGES?>icons/rating-gray.svg" alt="rating-gray" class="gray">
                                        <img src="<?=IMAGES?>icons/rating.svg" alt="rating" class="color" style="width: 75%;">
                                    </div>
                                    <div class="author">
                                        <div class="author-avatar">
                                            <img src="<?=IMAGES?>faq-user2.jpg" alt="" class="img_bg">
                                        </div>
                                        <div class="author-name">
                                            <span>Федор</span>
                                            <span class="text_fz14 text_gray-dark">
                                                1 сентября 2023
                                            </span>
                                        </div>
                                    </div>
                                    <div class="faq-list-item-text">
                                        Прежде всего, я хочу отметить, как приятно есть грецкие орехи. Они не только вкусные, но и полезные. Благодаря своему составу, они помогают поддерживать здоровье сердца и улучшают мозговую активность. Даже если попадаются немного горькие орехи, в целом они радуют своим вкусом и текстурой.
                                    </div>
                                    <div class="reviews-rating">
                                        <div class="reviews-rating-dislike">
                                            <img src="<?=IMAGES?>icons/dislike.svg" alt="">
                                            <span>2</span>
                                        </div>
                                        <div class="reviews-rating-like">
                                            <img src="<?=IMAGES?>icons/like.svg" alt="">
                                            <span>6</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="faq-list-item">
                                    <div class="info-top-rating">
                                        <img src="<?=IMAGES?>icons/rating-gray.svg" alt="rating-gray" class="gray">
                                        <img src="<?=IMAGES?>icons/rating.svg" alt="rating" class="color" style="width: 100%;">
                                    </div>
                                    <div class="author">
                                        <div class="author-avatar">
                                            <img src="<?=IMAGES?>faq-user2.jpg" alt="" class="img_bg">
                                        </div>
                                        <div class="author-name">
                                            <span>Федор</span>
                                            <span class="text_fz14 text_gray-dark">
                                                1 сентября 2023
                                            </span>
                                        </div>
                                    </div>
                                    <div class="faq-list-item-text">
                                        Я ставлю грецкому ореху 5 из 5 за его качество и питательность. Он действительно стоит своих денег.
                                    </div>
                                    <div class="reviews-rating">
                                        <div class="reviews-rating-dislike">
                                            <img src="<?=IMAGES?>icons/dislike.svg" alt="">
                                            <span>1</span>
                                        </div>
                                        <div class="reviews-rating-like">
                                            <img src="<?=IMAGES?>icons/like.svg" alt="">
                                            <span>3</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="catalog__list-body-nav">
                                <a href="" class="arrow left">
                                    <img src="<?=IMAGES?>icons/arrow-small.svg" alt="">
                                </a>
                                <a href="">1</a>
                                <span>2</span>
                                <a href="">3</a>
                                <a href="">4</a>
                                <a href="" class="arrow right">
                                    <img src="<?=IMAGES?>icons/arrow-small.svg" alt="">
                                </a>
                            </div>
                        </div>
                        <div class="reviews-side">
                            <div class="reviews-side-top text_fw600">
                                <div class="info-top-rating">
                                    <img src="<?=IMAGES?>icons/rating-gray.svg" alt="rating-gray" class="gray">
                                    <img src="<?=IMAGES?>icons/rating.svg" alt="rating" class="color" style="width: 100%;">
                                </div>
                                <span>
                                    <span><?=number_format($middle, 1, '.', '')?></span> 
                                    <span class="text_gray-middle">|</span> 
                                    <span><?=$count?> отзывов</span>
                                </span>
                            </div>
                            <div class="reviews-side-res">
                                <div class="reviews-side-line">
                                    <span class="all">Всего отзывов</span>
                                    <span>8</span>
                                </div>
                                <div class="reviews-side-line">
                                    <span>5 звезд</span>
                                    <div class="line">
                                        <span style="width: <?=($five / ($count / 100))?>%"></span>
                                    </div>
                                    <span><?=$five?></span>
                                </div>
                                <div class="reviews-side-line">
                                    <span>4 звезды</span>
                                    <div class="line">
                                        <span style="width: <?=($four / ($count / 100))?>%"></span>
                                    </div>
                                    <span><?=$four?></span>
                                </div>
                                <div class="reviews-side-line">
                                    <span>3 звезды</span>
                                    <div class="line">
                                        <span style="width: 0%"></span>
                                    </div>
                                    <span>0</span>
                                </div>
                                <div class="reviews-side-line">
                                    <span>2 звезды</span>
                                    <div class="line">
                                        <span style="width: 0%"></span>
                                    </div>
                                    <span>0</span>
                                </div>
                                <div class="reviews-side-line">
                                    <span>1 звезда</span>
                                    <div class="line">
                                        <span style="width: 0%"></span>
                                    </div>
                                    <span>0</span>
                                </div>
                            </div>
                            <button class="btn big white text_fz18">
                                <span>Оставить отзыв</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="product__info-item simple-tab-content">
                    <h2 class="page__block-title">Вопросы</h2>
                    <button class="btn white big text_fz18 page__block-title">
                        <span>Задать вопрос</span>
                    </button>
                    <div class="faq-wrap">
                        <div class="faq-list page__block-title">
                            <div class="faq-list-item">
                                <div class="author">
                                    <div class="author-avatar">
                                        <img src="<?=IMAGES?>faq-user1.jpg" alt="" class="img_bg">
                                    </div>
                                    <div class="author-name">
                                        <span>Анатолий</span>
                                        <span class="text_fz14 text_gray-dark">
                                            9 октября 2024
                                        </span>
                                    </div>
                                </div>
                                <div class="faq-list-item-text">
                                    Добрый день! Откуда грецкие орехи?
                                </div>
                                <div class="author">
                                    <div class="author-avatar">
                                        <img src="<?=IMAGES?>faq-user3.jpg" alt="" class="img_bg">
                                    </div>
                                    <span>Грецкие орехи выращивают в странах с теплым климатом, таких как Турция, Иран и США.</span>
                                </div>
                            </div>
                            <div class="faq-list-item">
                                <div class="author">
                                    <div class="author-avatar">
                                        <img src="<?=IMAGES?>faq-user2.jpg" alt="" class="img_bg">
                                    </div>
                                    <div class="author-name">
                                        <span>Федор</span>
                                        <span class="text_fz14 text_gray-dark">
                                            1 августа 2024
                                        </span>
                                    </div>
                                </div>
                                <div class="faq-list-item-text">
                                    Добрый день! Возможна ли доставка?
                                </div>
                                <div class="author">
                                    <div class="author-avatar">
                                        <img src="<?=IMAGES?>faq-user3.jpg" alt="" class="img_bg">
                                    </div>
                                    <span>Здравствуйте, Федор! Да, стоимость за доставку вы можете увидеть в корзине, в момент оформления вашего заказа.</span>
                                </div>
                            </div>
                        </div>
                        <div class="catalog__list-body-nav">
                            <a href="" class="arrow left">
                                <img src="<?=IMAGES?>icons/arrow-small.svg" alt="">
                            </a>
                            <a href="">1</a>
                            <span>2</span>
                            <a href="">3</a>
                            <a href="">4</a>
                            <a href="" class="arrow right">
                                <img src="<?=IMAGES?>icons/arrow-small.svg" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="home__catalog page__block pb100">
        <div class="container">
            <h2 class="page__block-title">Похожие товары</h2>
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