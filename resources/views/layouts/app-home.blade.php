<!DOCTYPE html>
<html lang="pt-BR">

<head>
    @include('includes.head')
</head>

<body class="bg-gray-50 min-h-screen flex flex-col min-h-screen">
    @include('includes.header-home')
    <main class="flex-1">
        @yield('content')
    </main>
    @include('includes.footer-home')
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/dark-mode-toggle.js') }}"></script>
    <script src="{{ asset('js/menu-toggle.js') }}"></script>
    <script src="{{ asset('js/profile-dropdown.js') }}"></script>
    @stack('scripts')
</body>

</html>
