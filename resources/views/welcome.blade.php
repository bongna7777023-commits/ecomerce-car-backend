<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SuperCar') }} — Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            body {
                margin: 0;
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                background: #0a0a0f;
                color: #e5e7eb;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .container {
                text-align: center;
                padding: 40px 20px;
            }
            .logo {
                font-size: 3rem;
                font-weight: 800;
                letter-spacing: -0.04em;
                background: linear-gradient(135deg, #dc2626, #ef4444);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .tagline {
                font-size: 1.25rem;
                color: #9ca3af;
                margin: 12px 0 32px;
            }
            .links {
                display: flex;
                gap: 16px;
                justify-content: center;
                flex-wrap: wrap;
            }
            .links a {
                display: inline-flex;
                align-items: center;
                padding: 14px 28px;
                border-radius: 14px;
                font-weight: 600;
                transition: all 0.2s ease;
                text-decoration: none;
            }
            .links a:hover {
                transform: translateY(-2px);
            }
            .btn-primary {
                background: linear-gradient(135deg, #dc2626, #991b1b);
                color: #fff;
                box-shadow: 0 10px 20px rgba(220, 38, 38, 0.25);
            }
            .btn-secondary {
                background: #1a1a24;
                color: #e5e7eb;
                border: 1px solid #2a2a3a;
            }
        </style>
    @endif
</head>
<body>
    <div class="container">
        <div class="logo">SuperCar</div>
        <p class="tagline">Premium supercar marketplace — Admin panel</p>
        <div class="links">
            <a href="{{ route('admin.login') }}" class="btn-primary">Admin Login</a>
            <a href="http://localhost:5173" class="btn-secondary">Visit Storefront</a>
        </div>
    </div>
</body>
</html>
