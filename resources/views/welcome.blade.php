<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('template.favicon')
    <title>Главная | KNM Equip</title>
    @vite(['resources/css/app.css', 'resources/css/welcome.css', 'resources/css/header.css', 'resources/css/footer.css', 'resources/js/app.js'])
</head>

<body>
    @include('template.header')
    <main class="page">
        <div class="container banner">
            <div class="bannerContent">
                <h1 class="pageTitle">Профессиональное оборудование<br>
                    для кафе и ресторанов</h1>
                <p class="text">Профессиональное оборудование обеспечивает стабильную работу кухни, <br>
                    ускоряет процессы и помогает поддерживать высокое качество обслуживания.</p>
                <a href="{{ route('catalog') }}" class="button">Перейти в каталог</a>
            </div>
        </div>
        <div class="container category">
            <h2 class="subTitle">Категории товаров</h2>
            <div class="categoryWrapper">
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
                <a href="#" class="categoryItem">
                    <img src="{{ asset('images/category-photo.webp') }}" class="categoryIMG" alt="Category Photo">
                    <div class="categoryTitle text">Кофейное<br>
                        оборудование</div>
                </a>
            </div>
            <a href="#" class="button">Перейти в каталог</a>
        </div>
        @include('template.popular-product')
        @include('template.promo')
        @include('template.whyUs')
        @include('template.review')
        <div class="container faq">
            <h2 class="subTitle">Отвечаем на частые вопросы</h2>
            <div class="accordion">
                <div class="accordion-item active">
                    <div class="accordion-title">
                        Присутствует ли гарантия на товар?
                    </div>
                    <div class="accordion-content" style="display: block;">
                        Гарантия на товар есть, сроки у каждого индивидуальны, подробности можно уточнить у менеджера.
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-title">
                        Присутствует ли гарантия на товар?
                    </div>
                    <div class="accordion-content">
                        Гарантия на товар есть, сроки у каждого индивидуальны, подробности можно уточнить у менеджера.
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-title">
                        Присутствует ли гарантия на товар?
                    </div>
                    <div class="accordion-content">
                        Гарантия на товар есть, сроки у каждого индивидуальны, подробности можно уточнить у менеджера.
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-title">
                        Присутствует ли гарантия на товар?
                    </div>
                    <div class="accordion-content">
                        Гарантия на товар есть, сроки у каждого индивидуальны, подробности можно уточнить у менеджера.
                    </div>
                </div>
            </div>
        </div>
        @include('template.contact')
    </main>
    @include('template.footer')
</body>

</html>
