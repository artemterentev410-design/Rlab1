@extends('layouts.app')

@section('title', 'Лента заказов')

@section('content')
    <section class="intro mb-4 p-4 p-md-5">
        <h1 class="display-5 fw-bold mb-2">Лента заказов</h1>
        <p class="mb-0">Найдите проект по своим навыкам или опубликуйте задачу для фрилансеров.</p>
    </section>

    <form class="row g-2 align-items-end mb-4" method="GET" action="{{ route('orders.index') }}">
        <div class="col-12 col-md">
            <label for="q" class="form-label">Поиск по названию</label>
            <input id="q" name="q" type="search" class="form-control" value="{{ $query }}" maxlength="100" placeholder="Например, дизайн сайта">
        </div>
        <div class="col-12 col-md-4">
            <label for="category" class="form-label">Категория</label>
            <select id="category" name="category" class="form-select">
                <option value="">Все категории</option>
                @foreach ($categories as $item)
                    <option value="{{ $item->id }}" @selected($category === $item->id)>{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-dark">Найти</button></div>
        @if ($query !== '' || $category)
            <div class="col-auto"><a class="btn btn-outline-secondary" href="{{ route('orders.index') }}">Сбросить</a></div>
        @endif
    </form>

    @if ($orders->isEmpty())
        <div class="empty-state p-4">
            @if ($query !== '' || $category)
                Заказы по заданным условиям не найдены.
            @else
                Заказов пока нет. <a href="{{ route('orders.create') }}">Опубликовать заказ</a>
            @endif
        </div>
    @else
        <p class="text-secondary mb-3">Найдено заказов: {{ $orders->total() }}</p>
        <div class="row g-3">
            @foreach ($orders as $order)
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="card order-card h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <span class="category align-self-start mb-3">{{ $order->category->name }}</span>
                            <h2 class="h5 order-title"><a href="{{ route('orders.show', $order) }}">{{ $order->title }}</a></h2>
                            <p class="text-secondary mb-3 description">{{ Str::limit($order->description, 135) }}</p>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @foreach ($order->skills as $skill)
                                    <span class="skill">{{ $skill->name }}</span>
                                @endforeach
                            </div>
                            <div class="summary d-flex justify-content-between align-items-baseline gap-2 flex-wrap mt-auto pt-3">
                                <strong>{{ number_format($order->budget, 0, ',', ' ') }} ₽</strong>
                                <span class="text-secondary">до {{ $order->deadline->format('d.m.Y') }}</span>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
    @endif
@endsection
