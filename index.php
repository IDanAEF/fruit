<?php 
    require 'header.php'; 

    global $cards;
?>
<main class="home">
    <section class="home__promo">
        <img src="<?=IMAGES?>promo-image.png" alt="promo" class="home__promo-image">
        <div class="container">
            <div class="home__promo-text">
                <h1>Ваш источник энергии и витаминов: натуральные орехи и сухофрукты</h1>
                <p class="text_fz18">С заботой о каждом клиенте и о каждом полезном компоненте</p>
                <div class="home__promo-icons">
                    <span>
                        <img src="<?=IMAGES?>home-promo-icon1.svg" alt="Весь товар сертифицирован">
                        Весь товар сертифицирован
                    </span>
                    <span>
                        <img src="<?=IMAGES?>home-promo-icon2.svg" alt="Удобная и быстрая доставка">
                        Удобная и быстрая доставка
                    </span>
                </div>
                <a href="/catalog/" class="btn big text_fz18">
                    <span>Перейти в каталог</span>
                </a>
            </div>
        </div>
    </section>
    <section class="home__about page__block">
        <div class="container">
            <div class="home__about-wrap">
                <div class="home__about-top text_fz18 text_fw600 text_center">
                    <img src="<?=IMAGES?>logo.png" alt="ФрутЛайф">
                    <span>Наш магазин — это место, где природа встречается с заботой. Мы тщательно отбираем лучшие орехи и сухофрукты со всего мира, чтобы предложить вам не только вкусные, но и максимально полезные продукты</span>
                </div>
                <div class="home__about-bott">
                    <span>
                        <img src="<?=IMAGES?>home-about-icon1.svg" alt="Более 15 лет на рынке">
                        Более 15 лет на рынке
                    </span>
                    <span>
                        <img src="<?=IMAGES?>home-about-icon2.svg" alt="Прямые поставки от заводов-изготовителей">
                        Прямые поставки от заводов-изготовителей
                    </span>
                </div>
            </div>
        </div>
    </section>
    <section class="home__catalog page__block">
        <div class="container">
            <h2 class="page__block-title">Новые поступления</h2>
            <div class="home__catalog-cards">
                <?php
                    foreach($cards as $cardKey => $card) {
                        getCatalogCard($card, $cardKey);
                    }
                ?>
            </div>
        </div>
    </section>
    <section class="home__sections page__block">
        <div class="container">
            <div class="home__sections-cards text_fz24">
                <?php
                    $sections = [
                        'Орехи',
                        'Сухофрукты',
                        'Цукаты',
                        'Смеси',
                        'Подарочные сертификаты',
                        'Накопительные скидки'
                    ];
                    $sectCount = count($sections);
                    $iter = 0;

                    foreach($sections as $key => $sect) {
                        if ($iter >= 6) $iter = 0;
                        ?>
                        <a href="/catalog/section/" class="home__sections-cards-item no-hover item<?=++$iter?><?=$key < $sectCount - 2 ? ' text_white' : ''?>">
                            <img src="<?=IMAGES?>home-sections<?=($key + 1)?>.jpg" alt="<?=$sect?>" class="img_bg">
                            <strong><?=$sect?></strong>
                        </a>
                        <?php 
                    }
                ?>
            </div>
        </div>
    </section>
    <section class="home__brands page__block">
        <div class="container">
            <h2 class="page__block-title">Популярные производители</h2>
            <div class="home__brands-cards">
                <?php
                    for($i = 1; $i <= 8; $i++) {
                        ?>
                        <div class="home__brands-cards-item">
                            <img src="<?=IMAGES?>builder-logo<?=$i?>.png" alt="brand">
                        </div>
                        <?php
                    }
                ?>
            </div>
        </div>
    </section>
    <section class="home__banner page__block pb100">
        <div class="home__banner-wrap">
            <picture>
                <source srcset="<?=IMAGES?>banner-back.webp" type="image/webp">
                <img src="<?=IMAGES?>banner-back.jpg" alt="Качество, польза и вкус в каждой упаковке" class="img_bg">
            </picture>
            <div class="container">
                <div class="home__banner-text">
                    <div class="default-text text_white text_fz18 text_fw600">
                        <h2>Качество, польза и вкус в каждой упаковке</h2>
                        <p>В нашем ассортименте — только свежие и высококачественные орехи и сухофрукты, которые станут идеальным дополнением к вашему здоровому питанию, даря энергию и наслаждение каждым кусочком</p>
                    </div>
                    <button class="btn big white text_fz18">
                        <span>Задать вопрос</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require 'footer.php'; ?>