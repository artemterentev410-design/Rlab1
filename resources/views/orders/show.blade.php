@extends('layouts.app')

@section('title', $order->title)

@section('content')
    <div class="reading-width">
        <a class="back-link" href="{{ route('orders.index') }}">← Все заказы</a>

        <article class="surface p-4 p-md-5 mt-3">
            <span class="category">{{ $order->category->name }}</span>
            <h1 class="h2 mt-3 mb-4 description">{{ $order->title }}</h1>

            <dl class="order-facts row g-3 mb-4 p-3">
                <div class="col-sm-6">
                    <dt>Бюджет</dt>
                    <dd>{{ number_format($order->budget, 0, ',', ' ') }} ₽</dd>
                </div>
                <div class="col-sm-6">
                    <dt>Срок сдачи</dt>
                    <dd>{{ $order->deadline->format('d.m.Y') }}</dd>
                </div>
            </dl>

            <h2 class="h5">Описание задачи</h2>
            <p class="description multiline mb-4">{{ $order->description }}</p>

            @if ($order->skills->isNotEmpty())
                <h2 class="h5">Навыки</h2>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($order->skills as $skill)
                        <span class="skill">{{ $skill->name }}</span>
                    @endforeach
                </div>
            @endif

            @if ($order->attachment)
                <a class="btn btn-outline-dark mb-4" href="{{ route('orders.attachment', $order) }}">Скачать техническое задание</a>
            @endif

            <div class="summary d-flex flex-wrap gap-2 pt-3">
                <a class="btn btn-primary" href="{{ route('orders.edit', $order) }}">Редактировать</a>
                <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Удалить заказ и его вложение?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Удалить</button>
                </form>
            </div>
        </article>
    </div>
@endsection
