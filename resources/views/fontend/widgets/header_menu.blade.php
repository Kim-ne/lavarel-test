 <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-7">
                        <div class="header__top__left">
                            <p>{{ $run_news }}</p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5">
                        <div class="header__top__right">
                            <div class="header__top__links">
                                @auth
                                    <a href="{{ route('profile') }}">Hello: {{ auth()->user()->fullname }}</a>
                                    <a href="{{ route('logout') }}">@lang('menu.logout')</a>
                                @else
                                    <a href="{{ route('login') }}">@lang('menu.login')</a>
                                @endauth


                            </div>
                            <div class="header__top__hover">
                                <span>@lang('menu.language') <i class="arrow_carrot-down"></i></span>
                                <ul>
                                    <li><a href="{{ route('lang.select',  'vi') }}">Tiếng Việt</a></li>
                                    <li><a href="{{ route('lang.select',  'en') }}">English</a></li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="header__logo">
                        <a href=""><img src="{{ asset('fontend/img/logo.png') }}" alt="" loading="lazy" decoding="async"></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li class="active"><a href="{{ route('home') }}">@lang('menu.home')</a></li>
                            <li><a href="{{ route('products.index')}}">@lang('menu.products')</a></li>
                            <li><a href="">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="{{ route('about') }}">@lang('menu.about')</a></li>
                                    {{-- <li><a href="{{ route('products.detail',['alias'=>$item->alias, 'id'=>$item->id]) }}">Products Details</a></li> --}}
                                    <li><a href="{{ route('cart.index') }}">@lang('menu.cart')</a></li>
                                    <li><a href="{{ route('cart.order') }}">@lang('menu.checkout')</a></li>
                                    {{-- <li><a href="{{ route('post.detail'['id'=>]) }}">@lang('menu.blog_detail')</a></li> --}}
                                </ul>
                            </li>
                            <li><a href="{{ route('post') }}">@lang('menu.blog')</a></li>
                            <li><a href="{{ route('contact') }}">@lang('menu.contact')</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3 col-md-3">
                    <div class="header__nav__option">
                        <a href="#" class="search-switch"><img src="{{ asset('fontend/img/icon/search.png') }}" alt="" loading="lazy" decoding="async"></a>
                        <a href="#"><img src="{{ asset('fontend/img/icon/heart.png') }}" alt="" loading="lazy" decoding="async"></a>
                        <a href="{{ route('cart.index') }}"><img src="{{ asset('fontend/img/icon/cart.png') }}" alt="" loading="lazy" decoding="async"> <span>0</span></a>
                        <div class="price">$0.00</div>
                    </div>
                </div>
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </header>
    <!-- Header Section End -->
