<!DOCTYPE html>
<html lang="pt-BR">

<head>
    @include('includes.head')
</head>


<body class="bg-gray-50 min-h-screen flex flex-col">
    @include('includes.header')
    <main class="py-8 flex-1">
        @yield('content')
    </main>
    @include('includes.footer')
    <script src="{{ asset('js/dark-mode-toggle.js') }}"></script>
</body>

</html>
