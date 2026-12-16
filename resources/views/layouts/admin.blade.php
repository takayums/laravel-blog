<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome</title>
    @fonts
    @vite (['resources/css/app.css', 'resources/js/app.js'])

    {{-- Remix Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body class="flex h-screen overflow-hidden flex-row bg-white font-space">
    <aside class="h-screen max-w-64 w-full border-r-2 border-third">
        <x-sidebar />
    </aside>
    <main class="flex-1 h-full p-8 space-y-8 overflow-y-auto">
        @yield('content')
    </main>
</body>

</html>
