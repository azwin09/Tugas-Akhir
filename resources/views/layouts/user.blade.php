<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('user.account-nav') {{-- Jika kamu punya navigasi khusus user --}}
    
    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>
