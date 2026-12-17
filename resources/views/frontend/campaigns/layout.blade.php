<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $brandName = config('app.name', 'MLM Software');
        $rawTitle = trim($__env->yieldContent('title', $brandName));
        $pageTitle = $rawTitle !== '' ? "{$rawTitle} - {$brandName}" : $brandName;
        $description = trim($__env->yieldContent('description', $brandName));
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            color: #0b1220;
            background:
                radial-gradient(circle at 8% 0%, rgba(37, 99, 235, 0.08), transparent 30%),
                radial-gradient(circle at 88% 4%, rgba(6, 182, 212, 0.07), transparent 28%),
                linear-gradient(180deg, #ffffff 0%, #f8fbff 44%, #ffffff 100%);
            min-height: 100vh;
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        a {
            color: inherit;
            text-decoration: none;
        }
        button {
            font: inherit;
            cursor: pointer;
        }
    </style>
    @stack('styles')
</head>

<body>
    @yield('content')
    @stack('scripts')
</body>

</html>
