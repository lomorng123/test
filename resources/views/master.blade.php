<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @yield('styles')
    <title>@yield('title', 'Coffee Shop')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            overflow-x: hidden;
            font-family: Arial, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background-color: #2b00ff;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #ffffff;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
            font-size: 16px;
            font-weight: 600;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #eaecee;
            color: #000000;
            border-left: 4px solid #ffc107;
        }

        .sidebar-title {
            color: #ffc107;
            font-weight: bold;
            padding: 0 20px 20px;
            font-size: 20px;
        }

        /* Top Navbar */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 220px;
            /* width of sidebar */
            right: 0;
            height: 60px;
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            padding: 0 20px;
            z-index: 1000;
        }

        /* Content */
        .content {
            width: 86vw;
            margin-left: 220px;
            /* width of sidebar */
            margin-top: 60px;
            /* height of top navbar */
            padding: 20px;
            background-color: #f8f9fa;
            min-height: calc(100vh - 60px);
            overflow-y: auto;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            @include('components.sidebar')

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">

                <!-- Navbar -->
                @include('components.navbar')
                <!-- Page Content -->
                <div class="content">
                    @yield('content')
                </div>

            </div>

        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    @yield('scripts')
</body>

</html>
