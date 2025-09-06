<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Beautiful Pink Theme with Bootstrap Enhancements */
        body {
            background: linear-gradient(135deg, #fff0f6 0%, #fce4ec 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
            box-shadow: 0 4px 20px rgba(233, 30, 99, 0.3);
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.75rem;
            color: white !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            padding: 0.75rem 1rem;
            margin: 0 0.25rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            color: white !important;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        /* Container */
        .container {
            max-width: 1200px;
        }

        /* Alert */
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
            color: #2e7d32;
        }

        .alert-info {
            background: linear-gradient(135deg, #f8bbd0 0%, #f48fb1 100%);
            color: #333;
        }

        .alert-warning {
            background: linear-gradient(135deg, #f48fb1 0%, #f06292 100%);
            color: #333;
        }

        /* Buttons */
        .btn {
            border-radius: 50px;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            border: none;
            background: linear-gradient(135deg, #f48fb1 0%, #e91e63 100%);
            color: white;
            cursor: pointer;
            outline: none;
            text-transform: uppercase;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(233, 30, 99, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            background: linear-gradient(135deg, #e91e63 0%, #f48fb1 100%);
            color: white;
            box-shadow: 0 8px 30px rgba(233, 30, 99, 0.7);
            transform: translateY(-4px) scale(1.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #c2185b 0%, #880e4f 100%);
            color: white;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
            box-shadow: 0 6px 20px rgba(194, 24, 91, 0.6);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #880e4f 0%, #c2185b 100%);
            box-shadow: 0 10px 35px rgba(194, 24, 91, 0.8);
            transform: translateY(-4px) scale(1.1);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            transition: left 0.5s ease;
            z-index: 1;
            border-radius: 50px;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transition: width 0.5s ease, height 0.5s ease;
            transform: translate(-50%, -50%);
            z-index: 0;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover::after {
            width: 350px;
            height: 350px;
        }

        .btn:hover {
            transform: translateY(-4px) scale(1.1);
            box-shadow: 0 10px 35px rgba(233, 30, 99, 0.7);
        }

        .btn:active {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(233, 30, 99, 0.4);
        }

        /* Tables */
        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .table thead th {
            background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(233, 30, 99, 0.05);
            transform: scale(1.01);
        }

        .table-dark {
            background: linear-gradient(135deg, #ad1457 0%, #880e4f 100%) !important;
        }

        .table-dark th, .table-dark td {
            color: #fff !important;
            border-color: rgba(255, 255, 255, 0.1);
        }

        /* Forms */
        .form-control {
            border-radius: 10px;
            border: 2px solid #e91e63;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
            background: white;
        }

        /* Card Enhancements */
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.25rem;
            }

            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('menus.index') }}">Aplikasi Pemesanan Resto Pujaa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('menus.index') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.create') }}">Pesan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.index') }}">Daftar Pesanan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>
</html>
