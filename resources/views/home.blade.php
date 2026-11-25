@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')

<style>
    .home-page {
        color: #080b18;
        padding-bottom: 45px;
    }

    .home-page * {
        box-sizing: border-box;
    }

    /* HERO */
    .home-hero {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        align-items: center;
        gap: 35px;
        padding: 48px;
        min-height: 370px;
        border-radius: 18px;
        background: linear-gradient(120deg, #15132e, #673ab7, #2962ff);
        color: white;
        box-shadow: 0 12px 30px rgba(41, 43, 120, .15);
    }

    .hero-label {
        display: inline-block;
        padding: 8px 13px;
        margin-bottom: 18px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.1);
        color: #e0e7ff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .hero-content h1 {
        font-size: clamp(30px, 4vw, 43px);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 18px;
    }

    .hero-content h1 span {
        color: #a5b4fc;
    }

    .hero-content p {
        max-width: 510px;
        color: #e0e7ff;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .hero-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-hero-primary {
        display: inline-block;
        padding: 12px 22px;
        border-radius: 9px;
        background: white;
        color: #673ab7;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-hero-primary:hover {
        color: #2962ff;
        transform: translateY(-2px);
    }

    .btn-hero-secondary {
        display: inline-block;
        padding: 12px 22px;
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 9px;
        color: white;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-hero-secondary:hover {
        background: rgba(255,255,255,.12);
        color: white;
    }

    .hero-image {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
    }

    .hero-image img {
        display: block;
        width: 100%;
        max-width: 440px;
        max-height: 270px;
        object-fit: contain;
        border-radius: 14px;
        filter: drop-shadow(0 12px 18px rgba(0,0,0,.2));
    }

    /* JUDUL SECTION */
    .home-section {
        margin-top: 48px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 22px;
    }

    .section-heading small {
        color: #673ab7;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .section-heading h2 {
        margin: 7px 0 0;
        font-size: 25px;
        font-weight: 800;
        color: #080b18;
    }

    .section-heading p {
        margin: 7px 0 0;
        color: #777e91;
        font-size: 13px;
    }

    .section-link {
        color: #673ab7;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    /* KARTU KURSUS */
    .course-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .course-card {
        overflow: hidden;
        height: 100%;
        border: 1px solid #e8e8f2;
        border-radius: 14px;
        background: white;
        box-shadow: 0 5px 18px rgba(20,20,60,.04);
        transition: .25s;
    }

    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(60,40,130,.1);
    }

    .course-card-top {
        height: 125px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #ede9fe, #dbeafe);
        font-size: 43px;
    }

    .course-card:nth-child(2) .course-card-top {
        background: linear-gradient(135deg, #e0e7ff, #dbeafe);
    }

    .course-card:nth-child(3) .course-card-top {
        background: linear-gradient(135deg, #ede9fe, #e0e7ff);
    }

    .course-card-body {
        padding: 21px;
    }

    .course-category {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f0eaff;
        color: #673ab7;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .course-card h3 {
        color: #080b18;
        font-size: 17px;
        font-weight: 750;
        margin-bottom: 10px;
    }

    .course-card p {
        color: #777e91;
        font-size: 13px;
        line-height: 1.7;
        min-height: 44px;
        margin-bottom: 18px;
    }

    .course-card a {
        display: inline-block;
        color: #673ab7;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .course-card a:hover {
        color: #2962ff;
    }

    /* KEUNGGULAN */
    .benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .benefit-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 22px;
        border: 1px solid #e8e8f2;
        border-radius: 13px;
        background: white;
    }

    .benefit-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 11px;
        background: #f0eaff;
        font-size: 20px;
    }

    .benefit-card h3 {
        margin: 2px 0 7px;
        font-size: 14px;
        font-weight: 750;
    }

    .benefit-card p {
        color: #777e91;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    /* AJAKAN DAFTAR */
    .home-cta {
        margin-top: 45px;
        padding: 32px;
        border-radius: 15px;
        background: linear-gradient(100deg, #673ab7, #2962ff);
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .home-cta h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .home-cta p {
        color: #e5e7ff;
        font-size: 13px;
        margin: 0;
    }

    .home-cta a {
        flex-shrink: 0;
        padding: 12px 20px;
        border-radius: 8px;
        background: white;
        color: #673ab7;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .home-hero {
            grid-template-columns: 1fr;
            padding: 35px;
        }

        .hero-image img {
            max-height: 220px;
        }

        .course-grid,
        .benefit-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .home-hero {
            padding: 25px;
        }

        .course-grid,
        .benefit-grid {
            grid-template-columns: 1fr;
        }

        .section-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .home-cta {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="home-page">

    {{-- BANNER UTAMA --}}
    <section class="home-hero">

        <div class="hero-content">

            <span class="hero-label">
                PLATFORM PEMBELAJARAN KURSUSKU
            </span>

            <h1>
                Selamat Datang di
                <span>KursusKu</span>
            </h1>

            <p>
                Informatika Rendy. Platform pembelajaran teknologi
                dan informatika untuk membantu meningkatkan kemampuan
                dan pengetahuan Anda melalui berbagai pilihan kursus.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('pendaftaran.create') }}"
                   class="btn-hero-primary">
                    Daftar Sekarang →
                </a>

                <a href="{{ route('courses.index') }}"
                   class="btn-hero-secondary">
                    Jelajahi Kursus
                </a>
            </div>

        </div>

        <div class="hero-image">
            <img
                src="{{ asset('images/banner-kursusku.jpeg') }}"
                alt="Banner KursusKu"
            >
        </div>

    </section>


    {{-- PILIHAN KURSUS --}}
    <section class="home-section">

        <div class="section-heading">
            <div>
                <small>PILIHAN PEMBELAJARAN</small>
                <h2>Temukan Kursus Anda</h2>
                <p>Pilih materi pembelajaran sesuai minat dan kebutuhan Anda.</p>
            </div>

            <a href="{{ route('courses.index') }}" class="section-link">
                Lihat Semua Kursus →
            </a>
        </div>

        <div class="course-grid">

            <article class="course-card">
                <div class="course-card-top">🌐</div>
                <div class="course-card-body">
                    <span class="course-category">WEB DEVELOPMENT</span>
                    <h3>Web Dasar</h3>
                    <p>
                        Pelajari dasar pembuatan website menggunakan
                        HTML, CSS, dan JavaScript.
                    </p>
                    <a href="{{ route('courses.index') }}">
                        Lihat Kursus →
                    </a>
                </div>
            </article>

            <article class="course-card">
                <div class="course-card-top">💻</div>
                <div class="course-card-body">
                    <span class="course-category">PEMROGRAMAN</span>
                    <h3>PHP Dasar</h3>
                    <p>
                        Pelajari pemrograman PHP untuk membangun
                        website yang dinamis.
                    </p>
                    <a href="{{ route('courses.index') }}">
                        Lihat Kursus →
                    </a>
                </div>
            </article>

            <article class="course-card">
                <div class="course-card-top">⚙️</div>
                <div class="course-card-body">
                    <span class="course-category">FRAMEWORK</span>
                    <h3>Laravel Dasar</h3>
                    <p>
                        Kenali framework Laravel dan pelajari
                        cara membangun aplikasi web.
                    </p>
                    <a href="{{ route('courses.index') }}">
                        Lihat Kursus →
                    </a>
                </div>
            </article>

        </div>

    </section>


    {{-- KEUNGGULAN KURSUSKU --}}
    <section class="home-section">

        <div class="section-heading">
            <div>
                <small>MENGAPA KURSUSKU?</small>
                <h2>Belajar Lebih Terarah</h2>
                <p>Fitur yang membantu proses pembelajaran Anda.</p>
            </div>
        </div>

        <div class="benefit-grid">

            <div class="benefit-card">
                <div class="benefit-icon">📚</div>
                <div>
                    <h3>Pilihan Kursus</h3>
                    <p>
                        Tersedia pilihan materi teknologi dan
                        informatika untuk dipelajari.
                    </p>
                </div>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">📝</div>
                <div>
                    <h3>Pendaftaran Mudah</h3>
                    <p>
                        Proses pendaftaran kursus dapat dilakukan
                        melalui sistem KursusKu.
                    </p>
                </div>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">🎓</div>
                <div>
                    <h3>Pengelolaan Kursus</h3>
                    <p>
                        Informasi kursus dan pendaftaran tersusun
                        dalam satu platform.
                    </p>
                </div>
            </div>

        </div>

    </section>


    {{-- AJAKAN DAFTAR --}}
    <section class="home-cta">

        <div>
            <h2>Mulai Perjalanan Belajar Anda!</h2>
            <p>
                Temukan kursus yang sesuai dan tingkatkan kemampuan
                Anda bersama KursusKu.
            </p>
        </div>

        <a href="{{ route('pendaftaran.create') }}">
            Daftar Sekarang →
        </a>

    </section>

</div>

@endsection
