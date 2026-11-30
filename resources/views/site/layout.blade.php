<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#041E42">
        <meta name="description" content="From Goregaon to Global, we are a team of digital professionals who help businesses grow through smart digital marketing and effective website solutions. You work directly with the people doing the work.">

        <title>G2G Tech Hub | Goregaon to Global</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
<body class="site-body">
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('site.partials.header')
    <main id="main-content" class="site-main-flow">
        @yield('main')
    </main>
    @include('site.partials.footer')
</body>
</html>
