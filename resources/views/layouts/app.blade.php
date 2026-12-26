<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Заказы') · Фриланс</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container d-flex align-items-center justify-content-between gap-3 py-3">
        <a class="brand" href="{{ route('orders.index') }}"><span class="brand-mark" aria-hidden="true">Ф</span> Фриланс</a>
        <a class="btn btn-primary" href="{{ route('orders.create') }}">+ Новый заказ</a>
    </div>
</header>

<main class="container py-4 py-md-5">
    @foreach (['success', 'warning'] as $type)
        @if (session($type))
            <div class="alert alert-{{ $type }}" role="status">{{ session($type) }}</div>
        @endif
    @endforeach
    @yield('content')
</main>
</body>
</html>
