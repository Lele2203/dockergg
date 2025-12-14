<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hệ thống Đặt vé xe')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-blue-900 shadow-md">
        <div class="container">
            <a class="navbar-brand font-bold text-xl" href="/">🚌 VEXERE-PRO</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item"><a class="nav-link text-white" href="/">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="/search">Tìm chuyến</a></li>
                    <li class="nav-item"><a class="nav-link text-yellow-400 font-bold" href="/admin/dashboard">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="min-h-screen">
        @yield('content')
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-10">
        <p>&copy; 2025 VeXeRe-Pro. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>