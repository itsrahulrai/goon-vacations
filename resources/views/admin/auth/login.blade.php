<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | {{ setting('site_name', 'Go On Vacations') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all-fontawesome.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Roboto:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --theme-color: #D4AF37;
            --theme-color2: #0F172A;
            --theme-color3: #C58A00;
            --theme-accent: #F8E7A1;
            --theme-bg-light: #FCFAF5;
            --theme-bg-light2: #F6F2E8;
            --body-text-color: #5F6368;
            --color-dark: #111827;
            --color-white: #FFFFFF;
            --color-gray: #E5E7EB;
            --box-shadow2: 0 12px 30px rgba(212, 175, 55, .18);
            --heading-font: "Playfair Display", serif;
            --body-font: "Roboto", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--theme-bg-light2);
            font-family: var(--body-font);
            padding: 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: var(--theme-bg-light);
            border-radius: 1rem;
            box-shadow: var(--box-shadow2);
            border: 1px solid rgba(0, 0, 0, .05);
            padding: 2.8rem 2.4rem;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--theme-color), var(--theme-accent), var(--theme-color));
        }

        .logo-badge {
            display: flex;
            justify-content: center;
            margin-bottom: 1.75rem;
        }

        .logo-badge img {
            max-height: 78px;
            display: block;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .12);
        }

        .login-card h5 {
            font-family: var(--heading-font);
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--color-dark);
            text-align: center;
            margin-bottom: .15rem;
        }

        .login-card .subtitle {
            color: var(--body-text-color);
            font-size: .88rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--color-dark);
            letter-spacing: .02em;
        }

        .form-control {
            padding: .7rem .9rem;
            border-radius: .5rem;
            border: 1px solid var(--color-gray);
            background: var(--color-white);
            font-size: .92rem;
            color: var(--color-dark);
        }

        .form-control:focus {
            border-color: var(--theme-color);
            box-shadow: 0 0 0 .2rem rgba(212, 175, 55, .15);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--theme-color), var(--theme-color3));
            color: var(--theme-color2);
            padding: .75rem;
            border-radius: .5rem;
            font-weight: 700;
            border: none;
            letter-spacing: .02em;
            transition: all .3s ease;
        }

        .btn-login:hover {
            filter: brightness(1.05);
            box-shadow: 0 8px 20px rgba(212, 175, 55, .35);
            color: var(--theme-color2);
        }

        .back-link {
            color: var(--body-text-color);
            font-size: .85rem;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--theme-color3);
        }

        .form-check-input:checked {
            background-color: var(--theme-color);
            border-color: var(--theme-color);
        }

        @media (max-width:480px) {
            .login-card {
                padding: 2.2rem 1.6rem;
            }

            .logo-badge img {
                max-height: 64px;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="logo-badge">
            <img src="{{ media(setting('logo'), 'assets/img/logo/logo2.png') }}" alt="">
        </div>
        <h5>Welcome Back!</h5>
        <p class="subtitle">Sign in to continue to your dashboard.</p>

        @include('admin.partials.alerts')

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required
                    autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>

        <p class="text-center mt-4 mb-0"><a href="{{ route('home') }}" class="back-link">&larr; Back to website</a></p>
    </div>
</body>

</html>
