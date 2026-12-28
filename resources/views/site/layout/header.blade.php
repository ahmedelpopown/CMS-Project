@php
    // One source for the site menu: adding a link means adding a row here.
    $navLinks = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'article.index', 'label' => 'Articles'],
        ['route' => 'category.index', 'label' => 'Categories'],
        ['route' => 'contact.index', 'label' => 'Contact-us'],
        ['route' => 'wishlist.index', 'label' => 'Wishlist'],
    ];

    // Where "Dashboard" points depends on the signed in user's rule.
    $dashboard = [
        'author' => ['route' => 'Author.dashboard.index', 'label' => 'Dashboard'],
        'admin' => ['route' => 'Admin.dashboard', 'label' => 'Dashboard'],
        'manager' => ['route' => 'Admin.dashboard', 'label' => 'Dashboard'],
    ];
@endphp

<!-- start Header -->
<header class="site-header">
    <a class="site-brand" href="{{ route('home') }}">{{ env('APP_NAME') }}</a>

    <button class="site-nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Menu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- form search -->
    <form class="site-search" action="{{ route('article.index') }}" method="GET">
        <input class="form-control" id="search" type="search" name="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
    </form>
    <!-- end form search -->

    <nav class="site-nav" id="site-nav">
        <ul class="site-nav__list">
            @foreach ($navLinks as $link)
            <li>
                <a class="site-nav__link {{ request()->routeIs($link['route']) ? 'is-active' : '' }}" href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
            </li>
            @endforeach

            @if (Auth::user())
            <li>
                <a class="site-nav__link" href="{{ route($dashboard[Auth::user()->rule->name]['route'] ?? 'profile.edit') }}">{{ $dashboard[Auth::user()->rule->name]['label'] ?? 'Profile' }}</a>
            </li>
            <li>
                <form class="site-nav__form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
            @else
            <li><a class="site-nav__link" href="{{ route('login.index') }}">Login</a></li>
            <li><a class="site-nav__link" href="{{ route('register.index') }}">Register</a></li>
            @endif
        </ul>
    </nav>
</header>
<!-- end Header -->

<script>
    (function () {
        var toggle = document.querySelector('.site-nav-toggle');
        var nav = document.getElementById('site-nav');

        if (!toggle || !nav) {
            return;
        }

        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    })();
</script>
