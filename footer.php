        <footer class="footer page__block" id="footer">
            <div class="container">
                <div class="footer__top">
                    <a href="/" class="footer__logo">
                        <img src="<?=IMAGES?>logo.png" alt="ФрутЛайф">
                    </a>
                    <form action="" class="form">
                        <span>Все самое выгодное и интересное в нашей новостной рассылке</span>
                        <label class="form-label with-btn">
                            <input type="text" name="" placeholder="Введите ваш e-mail" required>
                            <button>
                                <img src="<?=IMAGES?>icons/arrow.svg" alt="Отправить">
                            </button>
                        </label>
                    </form>
                </div>
                <div class="footer__middle page__block">
                    <div class="footer__middle-left">
                        <span class="text_gray-dark">Наши контакты</span>
                        <span>ООО «Фрутлайф»</span>
                        <a href="tel:+79215604647" class="text_fz32 text_fw700">+7 (921) 560-46-47</a>
                        <span>г. Санкт-Петербург, Софийская ул, д. 60 литера АЯ, офис 404-3 помещ. 11-н</span>
                        <a href="mailto:frutlife.ooo@mail.ru">frutlife.ooo@mail.ru</a>
                        <div class="footer__social">
                            <a href="" target="_blank">
                                <img src="<?=IMAGES?>icons/vk.svg" alt="VK">
                            </a>
                            <a href="" target="_blank">
                                <img src="<?=IMAGES?>icons/tg.svg" alt="Telegram">
                            </a>
                        </div>
                    </div>
                    <nav class="footer__nav text_gray-dark">
                        <ul>
                            <li><a href="/catalog/" class="text_black">Продукты</a></li>
                            <li><a href="/catalog/section/">Орехи</a></li>
                            <li><a href="/catalog/section/">Сухофрукты</a></li>
                            <li><a href="/catalog/section/">Цукаты</a></li>
                            <li><a href="/catalog/section/">Смеси</a></li>
                            <li><a href="/catalog/section/">Подарки</a></li>
                        </ul>
                    </nav>
                    <nav class="footer__nav text_gray-dark">
                        <ul>
                            <li><a href="/about/" class="text_black">О магазине</a></li>
                            <li><a href="/how/?block=payment">Оплата</a></li>
                            <li><a href="/how/?block=delivery">Доставка</a></li>
                            <li><a href="/reviews/">Отзывы</a></li>
                        </ul>
                    </nav>
                    <nav class="footer__nav text_gray-dark">
                        <ul>
                            <li><a href="/how/" class="text_black">Как заказать</a></li>
                            <li><a href="/how/?block=payment">Условия оплаты</a></li>
                            <li><a href="/how/?block=delivery">Условия доставки</a></li>
                            <li><a href="/how/?block=guarantees">Гарантия качества</a></li>
                        </ul>
                    </nav>
                    <nav class="footer__nav text_gray-dark">
                        <ul>
                            <li><a href="/profile/?block=discount" class="text_black">Скидки</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="footer__bott text_fz14 text_gray-dark">
                    <span>© <?=date('Y')?> ООО «Фрутлайф». Все права защищены</span>
                    <a href="/privacy/">Политика конфиденциальности</a>
                </div>
            </div>
        </footer>
    </div>

    <script src="/assets/js/fancybox.umd.js"></script>
    <script src="/assets/js/script.js"></script>
    <script src="/custom.js"></script>
</body>
</html>