<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>


</head>


<body>
    <div class="container">
        <div class="row align-items-center py-1 header">
            <div class="col-lg-4 col-5">
                <img src='<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg' width="321" height="79"
                    class="img-fluid">
            </div>
            <div class="col-lg-8 col-7 d-flex align-items-center justify-content-end d-flex mt-2 header-right">
                <div class="dropdown">
                    <button class="mt-1 panel-btn-2 dropdown-toggle" data-bs-toggle="dropdown" id="mainMenuBtn">
                        <?php
                        if (is_page('about')) {
                            echo 'О нас';
                        } elseif (is_page('contacts')) {
                            echo 'Контакты';
                        } else {
                            echo 'Главная';
                        }
                        ?>
                    </button>

                    <ul class="dropdown-menu" aria-labelledby="mainMenuBtn">

                        <li>
                            <a class="dropdown-item menu-item" data-menu="Главная"
                                href="<?php echo site_url('/'); ?>">Главная</a>
                        </li>

                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'header_main',
                            'container' => false,
                            'items_wrap' => '%3$s',
                            'menu_class' => 'header-menu',     
                            'link_class' => 'menu-font',
                        ));
                        ?>
                    </ul>


                </div>

                <div class="dropdown">
                    <button class="mt-1 panel-btn dropdown-toggle" data-bs-toggle="dropdown" id="cityBtn">
                        г. Челябинск
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item city-item" data-city="Челябинск" href="#">Челябинск</a></li>
                        <li><a class="dropdown-item city-item" data-city="Москва" href="#">Москва</a></li>
                        <li><a class="dropdown-item city-item" data-city="Санкт-Петербург" href="#">Санкт-Петербург</a>
                        </li>
                        <li><a class="dropdown-item city-item" data-city="Екатеринбург" href="#">Екатеринбург</a></li>
                        <li><a class="dropdown-item city-item" data-city="Казань" href="#">Казань</a></li>
                    </ul>
                </div>
                <div class="icon-btn" onclick="copyPhone()">
                    <img src='<?php echo get_template_directory_uri(); ?>/assets/images/phone.svg' alt="Телефон"
                        width="50" height="50">
                </div>
                <div>
                    <a href="https://t.me/slayboiy" target="_blank" class="icon-btn text-decoration-none text-dark">
                        <img src='<?php echo get_template_directory_uri(); ?>/assets/images/telegram.svg' alt="Telegram"
                            width="50" height="50">
                    </a>
                </div>
            </div>
        </div>