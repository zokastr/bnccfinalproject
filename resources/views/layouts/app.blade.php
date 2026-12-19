<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - PT ChipiChapa</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <a class="brand" href="{{ route('home') }}">Chipi<span>Chapa</span></a>

            <nav>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.*') ? 'active' : '' }}">Kelola Barang</a>
                        <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog') ? 'active' : '' }}">Lihat Katalog</a>
                        <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}">Semua Faktur</a>
                    @else
                        <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog') ? 'active' : '' }}">Katalog</a>
                        <a href="{{ route('invoices.create') }}" class="{{ request()->routeIs('invoices.create') ? 'active' : '' }}">
                            Faktur @if ($cartCount > 0)<span class="badge-count">{{ $cartCount }}</span>@endif
                        </a>
                        <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}">Riwayat Faktur</a>
                    @endif
                @endauth
            </nav>

            <div class="nav-user">
                @auth
                    <span>{{ auth()->user()->name }}
                        @if (auth()->user()->isAdmin())<span class="chip chip-admin">Admin</span>@endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" style="color:#cfe7e3">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-light">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} PT ChipiChapa &middot; Aplikasi Pendataan Barang
    </footer>

    @stack('scripts')
</body>
</html>
