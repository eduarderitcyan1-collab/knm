<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('template.favicon')
    <title>Каталог | KNM Equip</title>
    @vite(['resources/css/app.css', 'resources/css/catalog.css', 'resources/css/header.css', 'resources/css/footer.css', 'resources/js/app.js'])
</head>

<body>
    @include('template.header')
    <main class="page">
        <div class="container archiveBanner">
            <h1 class="pageTitle">Кофеварки</h1>
        </div>
        <div class="container catalogWrapper">
            <a href="#" class="button filterButton">Фильтр</a>
            <form class="filter__form disable" action="#" method="get">
                <div class="filter__title">Фильтр</div>
                <a href="#" class="closeFilter">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 54 54"
                        fill="none">
                        <path d="M5.05078 48.398L48.3997 5.05078" stroke="black" stroke-width="10.101"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M5.05078 5.05078L47.7168 47.7168" stroke="black" stroke-width="10.101"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
                <div class="filter__group">
                    <label class="filter__label">Цена</label>
                    <div class="filter__price">
                        <input type="number" name="min_price" class="filter__input" placeholder="100 ₽"
                            min="0" />
                        <span class="filter__separator">—</span>
                        <input type="number" name="max_price" class="filter__input" placeholder="1 000 ₽"
                            min="0" />
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Бренд
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Бренд 1</button>
                        <button type="button" class="filter__btn">Бренд 2</button>
                        <button type="button" class="filter__btn">Бренд 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Серия
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Серия 1</button>
                        <button type="button" class="filter__btn">Серия 2</button>
                        <button type="button" class="filter__btn">Серия 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Помещение
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Помещение 1</button>
                        <button type="button" class="filter__btn">Помещение 2</button>
                        <button type="button" class="filter__btn">Помещение 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Компрессор
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Компрессор 1</button>
                        <button type="button" class="filter__btn">Компрессор 2</button>
                        <button type="button" class="filter__btn">Компрессор 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Холод, кВт/ч
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Холод 1</button>
                        <button type="button" class="filter__btn">Холод 2</button>
                        <button type="button" class="filter__btn">Холод 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Страна производства
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Страна 1</button>
                        <button type="button" class="filter__btn">Страна 2</button>
                        <button type="button" class="filter__btn">Страна 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Цвет
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Цвет 1</button>
                        <button type="button" class="filter__btn">Цвет 2</button>
                        <button type="button" class="filter__btn">Цвет 3</button>
                    </div>
                </div>
                <div class="filter__group">
                    <label class="filter__label toggle">
                        Площадь покрытия
                        <span class="arrow">▼</span>
                    </label>
                    <div class="filter__buttons">
                        <button type="button" class="filter__btn">Площадь 1</button>
                        <button type="button" class="filter__btn">Площадь 2</button>
                        <button type="button" class="filter__btn">Площадь 3</button>
                    </div>
                </div>
                <div class="buttonWrapper">
                    <button type="reset" class="filter__apply button">Применить фильтр</button>
                    <button type="reset" class="filter__reset button">Сбросить фильтр</button>
                </div>
            </form>
            <div class="productsGrid">
                <a href="{{ route('single-product') }}" class="productItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                    <div class="priceWrapper">
                        <div class="salePrice">67 990 ₽</div>
                        <s class="oldPrice">67 990 ₽</s>
                    </div>
                    <div class="buttonWrapper">
                        <div class="button">
                            Подробнее
                        </div>
                    </div>
                </a>
                <a href="{{ route('single-product') }}" class="productItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                    <div class="priceWrapper">
                        <div class="salePrice">67 990 ₽</div>
                        <s class="oldPrice">67 990 ₽</s>
                    </div>
                    <div class="buttonWrapper">
                        <div class="button">
                            Подробнее
                        </div>
                    </div>
                </a>
                <a href="{{ route('single-product') }}" class="productItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                    <div class="priceWrapper">
                        <div class="salePrice">67 990 ₽</div>
                        <s class="oldPrice">67 990 ₽</s>
                    </div>
                    <div class="buttonWrapper">
                        <div class="button">
                            Подробнее
                        </div>
                    </div>
                </a>
                <a href="{{ route('single-product') }}" class="productItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                    <div class="priceWrapper">
                        <div class="salePrice">67 990 ₽</div>
                        <s class="oldPrice">67 990 ₽</s>
                    </div>
                    <div class="buttonWrapper">
                        <div class="button">
                            Подробнее
                        </div>
                    </div>
                </a>
                <a href="{{ route('single-product') }}" class="productItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                    <div class="priceWrapper">
                        <div class="salePrice">67 990 ₽</div>
                        <s class="oldPrice">67 990 ₽</s>
                    </div>
                    <div class="buttonWrapper">
                        <div class="button">
                            Подробнее
                        </div>
                    </div>
                </a>
                <a href="{{ route('single-product') }}" class="productItem">
                    <img src="{{ asset('images/no-photo.webp') }}" class="productIMG" alt="Product image" />
                    <div class="productTitle">Кофеварка HURAKAN HKN-ME709</div>
                    <div class="priceWrapper">
                        <div class="salePrice">67 990 ₽</div>
                        <s class="oldPrice">67 990 ₽</s>
                    </div>
                    <div class="buttonWrapper">
                        <div class="button">
                            Подробнее
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="container archiveDesc textBack">
            <h2 class="subTitle">Кофеварки</h2>
            <div class="content">
                <p class="text">
                    Кондиционер — неотъемлемая часть комфортной жизни в условиях жаркого лета или холодной зимы.
                    Качественную сплит-систему для своего дома,
                    офиса или другого помещения можно найти и купить в интернет-магазине БТ-сплит.
                </p>
                <p class="text">
                    В наличии широкий выбор кондиционеров различной мощности и производительности от ведущих мировых
                    брендов. Мы гарантируем качество всей
                    климатической техники. Предоставляем полный комплекс услуг по доставке и установке сплит-систем.
                </p>
                <p class="text">
                    Наши цены на кондиционеры доступны каждому, а профессиональные консультанты всегда готовы помочь с
                    выбором и ответить на все интересующие
                    вопросы. Мы стремимся сделать вашу жизнь максимально комфортной.
                </p>
                <p class="text">
                    Заказать кондиционеры и сплит-системы в Новороссийске уже сегодня можно на сайте БТ-сплит с
                    бесплатной доставкой по городу. Работаем также
                    по Анапе, Геленджику и другим ближайшим населенным пунктам. С нашей стороны гарантируется
                    индивидуальный подход и лучшие условия для
                    продуктивного сотрудничества с каждым покупателям.
                </p>
            </div>
        </div>
        @include('template.contact')
    </main>
    @include('template.footer')
</body>

</html>
