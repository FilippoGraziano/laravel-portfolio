<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    {{-- assets vite --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>

<body>

    <header class="border-bottom p-3 mb-3">

        <div class="d-flex justify-content-between align-items-center container">
            <h1>
                @yield('title')
            </h1>

            <nav class="d-flex gap-3">
                @yield('links')

                <a class="nav-link" href="{{ url('/') }}">Home</a>
            </nav>
        </div>

    </header>

    <main>

        <div class="container">
            <div>
                @yield('content')
            </div>
        </div>

    </main>

</body>

</html>
