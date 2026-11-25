<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            background: #f5f6fc;
            color: #111827;
        }

        /* Area utama halaman */
        .kursusku-main {
            width: 100%;
            min-height: calc(100vh - 82px);
        }

        /* Halaman Course, Enrollment, dan halaman umum */
        .kursusku-main-default {
            width: 100%;
            max-width: 1250px;
            margin: 0 auto;
            padding: 25px 20px;
        }

        /* Halaman Profil mengatur lebarnya sendiri */
        .kursusku-main-profile {
            width: 100%;
            padding: 1px 0 25px;
        }

        /* Login dan reset password */
        .kursusku-main-auth {
            width: 100%;
            padding: 0;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    @if (!request()->routeIs('login', 'password.*'))
        @include('partials.navbar')
    @endif

    <main class="kursusku-main">

        @if (request()->routeIs('login', 'password.*'))

            <div class="kursusku-main-auth">
                @yield('content')
            </div>

        @elseif (request()->routeIs('profile'))

            <div class="kursusku-main-profile">
                @yield('content')
            </div>

        @else

            <div class="kursusku-main-default">
                @yield('content')
            </div>

        @endif

    </main>

</body>
</html>
