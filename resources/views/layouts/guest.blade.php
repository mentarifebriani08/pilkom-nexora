
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PILKOM NEXORA') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #f5f7f2;
            color: #183c2d;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 22px;
            gap: 22px;
        }

        .auth-brand {
            position: relative;
            overflow: hidden;
            border-radius: 25px;
            background:
                radial-gradient(circle at 85% 15%, rgba(190,226,85,.2), transparent 28%),
                linear-gradient(145deg, #123d2c, #09291f);
            color: white;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: calc(100vh - 44px);
        }

        .brand-logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-logo span { color: #c6e85b; }

        .brand-content {
            position: relative;
            z-index: 1;
            max-width: 520px;
        }

        .brand-tag {
            display: inline-block;
            color: #d4ee82;
            background: rgba(198,232,91,.12);
            border: 1px solid rgba(198,232,91,.25);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .brand-content h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(35px, 4vw, 55px);
            line-height: 1.15;
            letter-spacing: -2px;
            margin: 0 0 20px;
        }

        .brand-content h1 span { color: #c6e85b; }

        .brand-content p {
            color: #c1d2c8;
            font-size: 15px;
            line-height: 1.9;
            max-width: 420px;
        }

        .brand-bottom {
            color: #a9c0b2;
            font-size: 12px;
        }

        .brand-decoration {
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(198,232,91,.13);
            border-radius: 50%;
            right: -100px;
            bottom: -100px;
            box-shadow: 0 0 0 35px rgba(198,232,91,.035),
                        0 0 0 75px rgba(198,232,91,.025);
        }

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 7%;
        }

        .auth-content {
            width: 100%;
            max-width: 440px;
        }

        .mobile-logo {
            display: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .mobile-logo span { color: #8cab31; }

        @media (max-width: 850px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                padding: 12px;
            }

            .auth-brand { display: none; }

            .auth-panel {
                min-height: calc(100vh - 24px);
                padding: 35px 20px;
            }

            .mobile-logo { display: block; }
        }
    </style>
</head>

<body>
    <main class="auth-wrapper">
        <section class="auth-brand">
            <a href="/" class="brand-logo" style="text-decoration:none;color:white;">
                NEXORA<span>.</span>
            </a>

            <div class="brand-content">
                <div class="brand-tag">DIGITAL TALENT & CAREER MANAGEMENT</div>

                <h1>
                    Discover Your
                    <span>Potential.</span>
                    Shape Your Future.
                </h1>

                <p>
                    Satu ruang digital untuk menghubungkan potensi,
                    kompetensi, dan peluang karier mahasiswa
                    Pendidikan Ilmu Komputer.
                </p>
            </div>

            <div class="brand-bottom">
                © {{ date('Y') }} PILKOM NEXORA · Universitas Pendidikan Indonesia
            </div>

            <div class="brand-decoration"></div>
        </section>

        <section class="auth-panel">
            <div class="auth-content">
                <a href="/" class="mobile-logo" style="text-decoration:none;color:#183c2d;">
                    NEXORA<span>.</span>
                </a>

                {{ $slot }}
            </div>
        </section>
    </main>
</body>
</html>
