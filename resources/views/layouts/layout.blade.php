<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome</title>
    @fonts
    @vite (['resources/css/app.css', 'resources/js/app.js'])

    {{-- Remic Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body class="flex min-h-screen flex-col bg-white font-archivo">
    @include('components.navbar')

    <main class="flex-1 h-full">
        @yield('content')
    </main>
    @include('components.footer')
</body>

</html>
