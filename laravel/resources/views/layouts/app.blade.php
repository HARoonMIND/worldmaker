<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Home') - WorldMakers.in - Job Civil Engg.(B.Tech, B.Arch, Polytech, ITI etc)</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #333333;
        }

        /* Header Styles */
        .top-header {
            background-color: #368ba2;
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .top-header a {
            color: white;
            transition: opacity 0.3s;
        }

        .top-header a:hover {
            opacity: 0.9;
            color: white;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 26px;
            font-weight: 700;
            color: #368ba2 !important;
        }

        .navbar-brand span {
            color: #00b19e;
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 5px;
            transition: color 0.3s;
            position: relative;
            padding: 0.5rem 0.5rem !important;
        }

        .nav-link:hover {
            color: #00b19e !important;
        }

        .nav-link.active {
            color: #00b19e !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: #00b19e;
            transition: width 0.3s;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 70%;
        }

        /* Buttons */
        .btn-primary {
            background: #00b19e;
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #008b7a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 177, 158, 0.3);
        }

        .btn-outline-primary {
            background: transparent;
            border: 2px solid #368ba2;
            color: #368ba2;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: #368ba2;
            color: white;
            transform: translateY(-2px);
        }

        .social-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 36px;
            margin-left: 8px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background: #00b19e;
            transform: translateY(-3px);
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
        }

        .footer a {
            color: #00b19e;
            text-decoration: none;
        }

        .footer a:hover {
            color: #368ba2;
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('includes.header')

    <main class="py-4">
        @yield('content')
    </main>

    @include('includes.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
