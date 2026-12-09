<nav class="navbar navbar-dark kursusku-navbar">
    <div class="container kursusku-nav-container">

        <!-- LOGO -->
        <a class="kursusku-brand"
           href="{{ auth()->check() ? route('dashboard') : route('home') }}">

            <img src="{{ asset('images/kursusku-logo.png') }}"
                 alt="Logo KursusKu">

            <span>
                Kursus<span class="brand-blue">Ku</span>
            </span>
        </a>

        <!-- MENU -->
        <div class="kursusku-menu">

            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}"
               class="kursusku-link">
                Beranda
            </a>

            @auth

                <a href="{{ route('courses.index') }}" class="kursusku-link">
                    Course
                </a>

                @if(Route::has('participants.index'))
                    <a href="{{ route('participants.index') }}"
                       class="kursusku-link">
                        Participant
                    </a>
                @endif

                <a href="{{ route('enrollments.index') }}" class="kursusku-link">
                    Enrollment
                </a>

                <a href="{{ route('profile.index') }}" class="kursusku-link">
                    Profil Saya
                </a>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="kursusku-logout-form">
                    @csrf

                    <button type="submit" class="kursusku-btn">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('public-registration.create') }}"
                   class="kursusku-link">
                    Daftar Kursus
                </a>

                <a href="{{ route('login') }}" class="kursusku-btn">
                    Login
                </a>

            @endauth

        </div>
    </div>
</nav>

<style>
    .kursusku-navbar {
        width: 100%;
        min-height: 82px;
        padding: 12px 0;
        background: #080b18;
        box-sizing: border-box;
    }

    .kursusku-nav-container {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        gap: 25px;
        box-sizing: border-box;
    }

    /* LOGO */
    .kursusku-brand {
        display: flex !important;
        flex-direction: row;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        color: #ffffff !important;
        text-decoration: none !important;
        font-size: 23px;
        font-weight: 700;
        white-space: nowrap;
    }

    .kursusku-brand img {
        width: 45px;
        height: 45px;
        object-fit: contain;
    }

    .kursusku-brand .brand-blue {
        color: #6366f1;
    }

    /* MENU */
    .kursusku-menu {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-end;
        flex-wrap: nowrap !important;
        gap: 22px;
        margin-left: auto;
    }

    .kursusku-link {
        display: inline-block;
        color: #ffffff !important;
        text-decoration: none !important;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
        transition: .3s;
    }

    .kursusku-link:hover {
        color: #818cf8 !important;
    }

    /* TOMBOL */
    .kursusku-btn {
        display: inline-block;
        border: none;
        border-radius: 7px;
        padding: 10px 20px;
        color: #ffffff !important;
        background: linear-gradient(90deg, #673ab7, #2962ff);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
    }

    .kursusku-btn:hover {
        opacity: .9;
    }

    .kursusku-logout-form {
        display: inline-flex;
        margin: 0;
        padding: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 850px) {
        .kursusku-nav-container {
            flex-wrap: wrap !important;
            justify-content: center !important;
            gap: 15px;
        }

        .kursusku-menu {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap !important;
            gap: 15px;
            margin-left: 0;
        }
    }

    @media (max-width: 480px) {
        .kursusku-menu {
            gap: 12px;
        }

        .kursusku-link {
            font-size: 12px;
        }
    }
</style>
