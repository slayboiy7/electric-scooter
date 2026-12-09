<?php get_header(); ?>
<title>ЛегкоКачу</title>

<div class="row hero section-gap">
    <div class="col-lg-12 col-12 px-0">
        <div class="purple-panel">
            <div class="purple-text">
                Арендовать <br>
                электровелосипед <br>
                в Челябинске
            </div>
            <div class="price">2900 в неделю</div>
        </div>
    </div>
</div>

<div class="row product-showcase section-gap">
    <div class="col-lg-12 col-12 text-center">
        <img src='<?php echo get_template_directory_uri(); ?>/assets/images/scooter.svg' alt="Продукт"
            class="img-fluid scooter-img">
    </div>
</div>

<div id="callbackForm" class="row callback-1 section-gap">
    <div class="col-lg-7 mx-auto ">
        <div class="white-panel-6">
            <div class="black-text">
                Оставь заявку и мы
                с тобой свяжемся
            </div>
            <form action="" method="get">
                <div class="phone-wrapper">
                    <div class="phone-input">

                        <span class="phone-prefix">+7</span>
                        <input id="phone" name="phone" type="text" class="phone-field" placeholder="(900) 000-00-00"
                            required oninvalid="this.setCustomValidity('Ничего не введено')"
                            oninput="this.setCustomValidity('')">

                    </div>
                </div>

                <button class="btn-book-3">Забронировать</button>
            </form>
        </div>
    </div>
</div>

<div class="row specs section-gap">
    <div class="col-lg-12 col-12">

        <div class="white-panel-2">
            <div class="specs-title">Характеристики:</div>

            <div class="specs-list">
                <div class="spec-item-2">
                    <span class="spec-label">Габариты</span>
                    <span class="spec-dots"></span>
                    <span class="spec-value">145/29/69</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Максимальная скорость</span>
                    <span class="spec-dots"></span>
                    <span class="spec-value">до 45 км/ч</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Время полной зарядки</span>
                    <span class="spec-dots"></span>
                    <span class="spec-value">до 8 часов</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Мощность двигателя</span>
                    <span class="spec-dots"></span>
                    <span class="spec-value">240 Ватт</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Пробег с одной батареей</span>
                    <span class="spec-dots"></span>
                    <span class="spec-value">до 50 км</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row advantages-title section-gap">
    <div class="col-lg-12 col-12">
        <div class="purple-panel-2">
            <div class="purple-text-2">
                Преимущества
            </div>
        </div>
    </div>
</div>

<div class="row advantages-1 section-gap">

    <div class="col-lg-6 col-12">
        <div class="white-panel-3">
            <div class="specs-title">Низкая цена</div>
            <div class="specs-icon"> <img src='<?php echo get_template_directory_uri(); ?>/assets/images/wallet.png'
                    alt="Продукт" class="img-fluid benefits">
            </div>
            <span class="spec-label">Мы предлагаем самые <br>
                низкие цены на рынке.</span>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="white-panel-3">
            <div class="specs-title">Обслуживание и ремонт</div>
            <div class="specs-icon"> <img src='<?php echo get_template_directory_uri(); ?>/assets/images/repair.png'
                    alt="Продукт" class="img-fluid benefits">
            </div>
            <span class="spec-label">В случае поломки электровелосипеда наши мастера починят его быстро и дешево.</span>
        </div>
    </div>

</div>

<div class="row advantages-2 section-gap">
    <div class="col-lg-6 col-12">
        <div class="white-panel-3 ">
            <div class="specs-title">Качество</div>
            <div class="specs-icon"> <img src='<?php echo get_template_directory_uri(); ?>/assets/images/quality.png'
                    alt="Продукт" class="img-fluid benefits">
            </div>
            <span class="spec-label">Качественные и комфортные <br>
                электровелосипеды.</span>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="white-panel-3">
            <div class="specs-title">Без залога</div>
            <div class="specs-icon"> <img src='<?php echo get_template_directory_uri(); ?>/assets/images/happiness.png'
                    alt="Продукт" class="img-fluid benefits">
            </div>
            <span class="spec-label">
                Аренда без залога — просто, <br>
                удобно и быстро.
            </span>
        </div>
    </div>
</div>

<div class="row callback-2 section-gap">
    <div class="col-lg-12 col-12">
        <div class="callback-2">
            <button class="btn-base btn-book-2" onclick="scrollToForm()">Арендовать</button>
        </div>
    </div>
</div>

<div class="row additional-options section-gap">
    <div class="col-lg-7 col-10 mx-auto">
        <div class="white-panel-2 white-panel-4">
            <div class="specs-title">Дополнительные опции:</div>

            <div class="specs-list">
                <div class="spec-item-2">
                    <span class="spec-label">Габариты</span>
                    <span class="spec-label">950 р</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Дополнительна батарея</span>
                    <span class="spec-label">1400 р</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Зарядное устройство</span>
                    <span class="spec-label">500 р</span>
                </div>
                <div class="spec-item-2">
                    <span class="spec-label">Усиленный цепной замок</span>
                    <span class="spec-label">900 р</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>