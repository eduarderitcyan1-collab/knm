<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('template.favicon')
    <title>Корзина | KNM Equip</title>
    @vite(['resources/css/app.css', 'resources/css/cart.css', 'resources/css/header.css', 'resources/css/footer.css', 'resources/js/app.js', 'resources/js/cart.js'])
</head>

<body>
    @include('template.header')
    <main class="page">
        <div class="container">
            <h1 class="pageTitle">
                Корзина
                <span class="cartQuan">(2 товара)</span>
            </h1>
        </div>
        <div class="container cartWrapper">
            <div class="cartProduct">
                <div class="cartProductItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="cartProductItemContent">
                        <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                        <div class="cartProductItemPrice">
                            <div class="counter">
                                <button class="minus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="2"
                                        viewBox="0 0 14 2" fill="none">
                                        <path d="M0.75 0.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <span class="value">1</span>
                                <button class="plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 14 14" fill="none">
                                        <path d="M0.75 6.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 12.75V0.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="priceWrapper">
                                <div class="salePrice">67 990 ₽</div>
                                <s class="oldPrice">67 990 ₽</s>
                            </div>
                        </div>
                        <a href="#" class="removeProduct button">Удалить товар с корзины</a>
                    </div>
                </div>
                <div class="cartProductItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="cartProductItemContent">
                        <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                        <div class="cartProductItemPrice">
                            <div class="counter">
                                <button class="minus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="2"
                                        viewBox="0 0 14 2" fill="none">
                                        <path d="M0.75 0.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <span class="value">1</span>
                                <button class="plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 14 14" fill="none">
                                        <path d="M0.75 6.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 12.75V0.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="priceWrapper">
                                <div class="salePrice">67 990 ₽</div>
                                <s class="oldPrice">67 990 ₽</s>
                            </div>
                        </div>
                        <a href="#" class="removeProduct button">Удалить товар с корзины</a>
                    </div>
                </div>
                <div class="cartProductItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="cartProductItemContent">
                        <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                        <div class="cartProductItemPrice">
                            <div class="counter">
                                <button class="minus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="2"
                                        viewBox="0 0 14 2" fill="none">
                                        <path d="M0.75 0.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <span class="value">1</span>
                                <button class="plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 14 14" fill="none">
                                        <path d="M0.75 6.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 12.75V0.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="priceWrapper">
                                <div class="salePrice">67 990 ₽</div>
                                <s class="oldPrice">67 990 ₽</s>
                            </div>
                        </div>
                        <a href="#" class="removeProduct button">Удалить товар с корзины</a>
                    </div>
                </div>
                <div class="cartProductItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="cartProductItemContent">
                        <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                        <div class="cartProductItemPrice">
                            <div class="counter">
                                <button class="minus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="2"
                                        viewBox="0 0 14 2" fill="none">
                                        <path d="M0.75 0.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <span class="value">1</span>
                                <button class="plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 14 14" fill="none">
                                        <path d="M0.75 6.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 12.75V0.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="priceWrapper">
                                <div class="salePrice">67 990 ₽</div>
                                <s class="oldPrice">67 990 ₽</s>
                            </div>
                        </div>
                        <a href="#" class="removeProduct button">Удалить товар с корзины</a>
                    </div>
                </div>
                <div class="cartProductItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="cartProductItemContent">
                        <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                        <div class="cartProductItemPrice">
                            <div class="counter">
                                <button class="minus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="2"
                                        viewBox="0 0 14 2" fill="none">
                                        <path d="M0.75 0.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <span class="value">1</span>
                                <button class="plus">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 14 14" fill="none">
                                        <path d="M0.75 6.75H12.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 12.75V0.75" stroke="#252525" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="priceWrapper">
                                <div class="salePrice">67 990 ₽</div>
                                <s class="oldPrice">67 990 ₽</s>
                            </div>
                        </div>
                        <a href="#" class="removeProduct button">Удалить товар с корзины</a>
                    </div>
                </div>
            </div>
            <div class="cartDetails">
                <h2 class="subTitle">Детали заказа</h2>
                <div class="detailsWrapper">
                    <div class="detailsItem">
                        <div class="delailName">Товаров</div>
                        <div class="delailVal cartQuan"></div>
                    </div>
                    <div class="detailsItem">
                        <div class="delailName">Итого</div>
                        <div class="delailVal totalPrice"></div>
                    </div>
                </div>
                <a href="{{ route('checkout') }}" class="button">Оформить заказ</a>
            </div>
        </div>
    </main>
    @include('template.footer')
</body>

</html>
