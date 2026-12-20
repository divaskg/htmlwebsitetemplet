<header class="site-header">
    <div class="wrap site-header__bar">
        <a class="brand" href="{{ route('home') }}" aria-label="PROMOTECH India, home">PROMOTECH <span>India</span></a>

        <nav class="nav" aria-label="Main">
            <ul class="nav__list">
                <li class="nav__item">
                    <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="mega-products" data-mega-toggle>Products</button>
                    <div class="mega" id="mega-products" data-open="false">
                        <ul class="mega__grid">
                            @foreach ($navCategories as $category)
                                <li><a class="mega__link" href="/products/{{ $category->slug }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </li>
                @foreach (config('navigation.main') as $item)
                    <li><a class="nav__link" href="{{ $item['path'] }}" @if (request()->is(ltrim($item['path'], '/').'*')) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="mobile-nav" data-menu-btn>Menu</button>
    </div>

    <nav class="mobile-nav" id="mobile-nav" data-open="false" aria-label="Mobile">
        <div class="wrap">
            <ul>
                <li><a href="/products">Products</a></li>
                @foreach ($navCategories as $category)
                    <li class="sub"><a href="/products/{{ $category->slug }}">{{ $category->name }}</a></li>
                @endforeach
                @foreach (config('navigation.main') as $item)
                    <li><a href="{{ $item['path'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </nav>
</header>
