<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('template.favicon')
    <title>Страница товара | KNM Equip</title>
    @vite(['resources/css/app.css', 'resources/css/single-product.css', 'resources/css/header.css', 'resources/css/footer.css', 'resources/js/app.js'])
</head>

<body>
    @include('template.header')
    <main class="page">
        <div class="container productBanner">
            <a href="{{ asset('images/no-photo.webp') }}" class="glightbox" data-gallery="product-gallery">
                <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
            </a>
            <div class="productContent">
                <h1 class="pageTitle">Кофеварка HURAKAN HKN-ME709</h1>
                <div class="shortDesc textBack">
                    <p class="text">
                        Сплит-система кондиционер Ballu BSNI-10HN8 - это надежный выбор для создания комфортной
                        атмосферы в вашем доме или офисе.
                    </p>
                </div>
                <div class="productPrice">
                    <div class="priceWrapper">
                        <s class="oldPrice">67 990 ₽</s>
                        <div class="salePrice">67 990 ₽</div>
                    </div>
                    <a href="{{ route('cart') }}" class="button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                            fill="none">
                            <path
                                d="M5.8947 19.975C5.39823 19.975 4.975 19.7982 4.625 19.4447C4.275 19.0912 4.1 18.6661 4.1 18.1697C4.1 17.6732 4.27677 17.25 4.6303 16.9C4.98385 16.55 5.40885 16.375 5.9053 16.375C6.40177 16.375 6.825 16.5518 7.175 16.9053C7.525 17.2589 7.7 17.6839 7.7 18.1803C7.7 18.6768 7.52323 19.1 7.1697 19.45C6.81615 19.8 6.39115 19.975 5.8947 19.975ZM15.8947 19.975C15.3982 19.975 14.975 19.7982 14.625 19.4447C14.275 19.0912 14.1 18.6661 14.1 18.1697C14.1 17.6732 14.2768 17.25 14.6303 16.9C14.9838 16.55 15.4088 16.375 15.9053 16.375C16.4018 16.375 16.825 16.5518 17.175 16.9053C17.525 17.2589 17.7 17.6839 17.7 18.1803C17.7 18.6768 17.5232 19.1 17.1697 19.45C16.8162 19.8 16.3912 19.975 15.8947 19.975ZM4.6 3.475L7.35 9.175H14.55L17.675 3.475H4.6ZM3.85 1.975H18.5768C18.9596 1.975 19.2508 2.15 19.4505 2.5C19.6502 2.85 19.65 3.2 19.45 3.55L16.075 9.625C15.8917 9.94167 15.6537 10.1958 15.361 10.3875C15.0684 10.5792 14.748 10.675 14.4 10.675H6.825L5.425 13.275H17.7V14.775H5.65C4.95 14.775 4.44583 14.5417 4.1375 14.075C3.82917 13.6083 3.83333 13.0833 4.15 12.5L5.75 9.55L1.95 1.5H0V0H2.925L3.85 1.975Z"
                                fill="#000" />
                        </svg>
                        В корзину
                    </a>
                </div>
            </div>
        </div>
        <div class="container productChar">
            <div class="charTitle subTitle">Характеристики</div>
            <div class="productCharGrid">
                <div class="charWrapper">
                    <div class="charItem">
                        <div class="charName">Страна производства</div>
                        <div class="charSep"></div>
                        <div class="charVal">Китай</div>
                    </div>
                    <div class="charItem">
                        <div class="charName">Площадь покрытия</div>
                        <div class="charSep"></div>
                        <div class="charVal">27 м²</div>
                    </div>
                    <div class="charItem">
                        <div class="charName">Компрессор</div>
                        <div class="charSep"></div>
                        <div class="charVal">Инвертор</div>
                    </div>
                    <div class="charItem">
                        <div class="charName">Холод, кВт/ч</div>
                        <div class="charSep"></div>
                        <div class="charVal">2.7</div>
                    </div>
                </div>
                <div class="charWrapper">
                    <div class="charItem">
                        <div class="charName">Страна производства</div>
                        <div class="charSep"></div>
                        <div class="charVal">Китай</div>
                    </div>
                    <div class="charItem">
                        <div class="charName">Площадь покрытия</div>
                        <div class="charSep"></div>
                        <div class="charVal">27 м²</div>
                    </div>
                    <div class="charItem">
                        <div class="charName">Компрессор</div>
                        <div class="charSep"></div>
                        <div class="charVal">Инвертор</div>
                    </div>
                    <div class="charItem">
                        <div class="charName">Холод, кВт/ч</div>
                        <div class="charSep"></div>
                        <div class="charVal">2.7</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container description">
            <h2 class="subTitle">Описание</h2>
            <div class="productDescription textBack">
                <p class="text">
                    Сплит-система кондиционер Ballu BSNI-10HN8 - это надежный выбор для создания комфортной
                    атмосферы в
                    вашем доме или офисе.
                </p>
                <p class="text">
                    При современных требованиях к климатическому комфорту этот кондиционер обеспечивает мощное и
                    эффективное охлаждение, а также обогрев в холодный период.
                </p>
                <p class="text">
                    Данная модель отличается стильным дизайном и компактными размерами, что позволяет легко вписать
                    ее в
                    любой интерьер. Ballu BSNI-10HN8 оснащена передовыми технологиями, благодаря которым вы сможете
                    наслаждаться свежим воздухом без резких перепадов температуры.
                </p>
            </div>
        </div>
        @include('template.popular-product')
    </main>
    @include('template.footer')
</body>

</html>
