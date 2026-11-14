<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/scss/app.scss', 'resources/js/app.js', 'resources/js/script.js'])
    @stack('styles')
</head>

<body class="@yield('body-class')">
    @yield('body')

    @stack('scripts')
</body>

</html>
