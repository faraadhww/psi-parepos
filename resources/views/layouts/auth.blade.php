<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PARE POS - Login</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"> 
    <style>
        .login-split {
            min-height: 100vh;
        }
    </style>
</head>
@vite('resources/css/app.css')
<body class="bg-gray-100 font-sans">
    
    @yield('content')
    
</body>
</html>