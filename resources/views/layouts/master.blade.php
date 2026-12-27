<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@lang('main.online_shop'): @yield('title')</title>

    <script src="/js/jquery.min.js"></script>
    <script src="/js/bootstrap.min.js"></script>
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/starter-template.css?v={{ filemtime(public_path('css/starter-template.css')) }}" rel="stylesheet">
    <link href="/css/product.css?v={{ filemtime(public_path('css/product.css')) }}" rel="stylesheet">
    <link href="/css/basket.css?v={{ filemtime(public_path('css/basket.css')) }}" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="header-top">
        <div class="container">
            <div class="site-brand">@lang('main.online_shop')</div>
        </div>
    </div>

    <nav class="navbar navbar-inverse">
        <div class="container">
            <div id="navbar" class="header-nav-wrapper">
                <ul class="nav navbar-nav main-center-nav">
                    <li @routeactive('index')><a href="{{ route('index') }}">@lang('main.all_products')</a></li>
                    <li @routeactive('categor*')><a href="{{ route('categories') }}">@lang('main.categories')</a></li>
                    <li @routeactive('basket*')><a href="{{ route('basket') }}">@lang('main.cart')</a></li>
                </ul>

                <ul class="nav navbar-nav navbar-right auth-nav">
                    @guest
                        <li><a href="{{ route('login') }}" class="nav-login-btn">@lang('main.login')</a></li>
                    @endguest

                    @auth
                        @admin
                        <li><a href="{{ route('home') }}">@lang('main.admin_panel')</a></li>
                    @else
                        <li><a href="{{ route('person.orders.index') }}">@lang('main.my_orders')</a></li>
                        @endadmin
                        <li><a href="{{ route('get-logout') }}" class="nav-login-btn">@lang('main.logout')</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="container">
    <div class="starter-template">
        @if(session()->has('success'))
            <p class="alert alert-success">{{ session()->get('success') }}</p>
        @endif
        @if(session()->has('warning'))
            <p class="alert alert-warning">{{ session()->get('warning') }}</p>
        @endif
        @yield('content')
    </div>
</div>

<footer>
    <div class="container">
        <div class="footer-stack">
            <div class="footer-block">
                <p class="footer-title">@lang('main.online_shop')</p>
                <p class="footer-text">Оригинальная техника и цены как в далеком 2014-ом году. Посещение данного сайта вызывает ностальгические чувства</p>
            </div>
            <div class="footer-block">
                <p class="footer-title">Режим работы</p>
                <p class="footer-text">Ежедневно с 09:00 до 21:00. Доставка по Москве и всей России.</p>
            </div>
            <div class="footer-block">
                <p class="footer-title">Контакты</p>
                <p class="footer-text">+7 (495) 000-00-00 • support@internet-shop.ru</p>
            </div>
        </div>
        <div class="footer-bottom">
            © 2014-2026 @lang('main.online_shop'). Все права защищены.
        </div>
    </div>
</footer>

</body>
</html>
