<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <!-- Scripts -->
    @if(app()->environment('production'))
        <link rel="stylesheet" href="{{ asset('build/assets/app-2e1630bf.css') }}">
        <script type="module" src="{{ asset('build/assets/app-b8e5abfa.js') }}"></script>
    @else
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @endif
    <script src="{{ asset('js/functions.js') }}"></script>
</head>
<body>
    <div id="app">
<!--        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    &lt;!&ndash; Left Side Of Navbar &ndash;&gt;
                    <ul class="navbar-nav me-auto">

                    </ul>

                    &lt;!&ndash; Right Side Of Navbar &ndash;&gt;
                    <ul class="navbar-nav ms-auto">
                        &lt;!&ndash; Authentication Links &ndash;&gt;
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>-->

        <main>
            @php
                if (Auth::check())
                {
                    $user = Auth::user();
                    $name = $user->name_auth ?? ''; //Имя
                    $surname = $user->surname ?? ''; //Фамилия
                    $fullName = trim($name . " " . $surname);
                    if (empty($fullName)) {
                        $fullName = $user->name ?? 'Пользователь';
                    }
                    $club_id = $user->club_id ?? 1;
                    $user_id = $user->id;
                    $icon = $user->icon ?? '/images/default-avatar.png';
                }
                else {
                    $fullName = "Гость";
                    $club_id = 1;
                    $user_id = null;
                    $icon = '/images/default-avatar.png';
                }
            @endphp
            <div style="display: flex">
                <left-menu></left-menu>
                <div>
                    <top name="{{ $fullName }}" club_id="{{ $club_id }}" user_id="{{ $user_id }}" icon="{{ $icon }}"></top>
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</body>
</html>
