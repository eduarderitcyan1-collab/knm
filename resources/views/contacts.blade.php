<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('template.favicon')
    <title>Контакты | KNM Equip</title>
    @vite(['resources/css/app.css', 'resources/css/header.css', 'resources/css/footer.css', 'resources/js/app.js'])
</head>

<body>
    @include('template.header')
    <div class="page">
        @include('template.contact')
    </div>
    @include('template.footer')
</body>

</html>
