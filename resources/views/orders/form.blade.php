@extends('layouts.app')

@section('title', $order->exists ? 'Редактирование заказа' : 'Новый заказ')

@section('content')
    @php
        $value = static fn ($field, $default = null) => is_scalar(old($field, $default)) ? old($field, $default) : '';
    @endphp
    <div class="reading-width">
        <a class="back-link" href="{{ $order->exists ? route('orders.show', $order) : route('orders.index') }}">← {{ $order->exists ? 'К заказу' : 'К заказам' }}</a>
        <h1 class="h2 mt-3 mb-4">{{ $order->exists ? 'Редактирование заказа' : 'Новый заказ' }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Проверьте данные заказа.</strong>
                <ul class="mb-0 mt-2">
                    @foreach (array_unique($errors->all()) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="surface p-4 p-md-5" method="POST" enctype="multipart/form-data"
              action="{{ $order->exists ? route('orders.update', $order) : route('orders.store') }}">
            @csrf
            @if ($order->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="title" class="form-label">Название заказа</label>
                <input id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ $value('title', $order->title) }}" required minlength="5" maxlength="120">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Описание задачи</label>
                <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                          required minlength="20" maxlength="5000">{{ $value('description', $order->description) }}</textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="budget" class="form-label">Бюджет, ₽</label>
                    <input id="budget" name="budget" type="number" class="form-control @error('budget') is-invalid @enderror"
                           value="{{ $value('budget', $order->budget) }}" required min="100" max="10000000" step="1">
                </div>
                <div class="col-sm-6">
                    <label for="deadline" class="form-label">Срок сдачи</label>
                    <input id="deadline" name="deadline" type="date" class="form-control @error('deadline') is-invalid @enderror"
                           value="{{ $value('deadline', $order->deadline?->format('Y-m-d')) }}" required min="2000-01-01" max="2099-12-31">
                </div>
            </div>

            <div class="mb-4">
                <label for="category_id" class="form-label">Категория</label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Выберите категорию</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($value('category_id', $order->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <fieldset class="mb-4">
                <legend class="form-label">Навыки <span class="text-secondary fw-normal">(необязательно)</span></legend>
                @php
                    $selectedSkills = old('_token') ? (array) old('skills', []) : $order->skills->modelKeys();
                @endphp
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($skills as $skill)
                        <input type="checkbox" class="btn-check" id="skill-{{ $skill->id }}" name="skills[]" value="{{ $skill->id }}"
                               @checked(in_array($skill->id, $selectedSkills))>
                        <label class="btn btn-sm btn-outline-secondary" for="skill-{{ $skill->id }}">{{ $skill->name }}</label>
                    @endforeach
                </div>
                <div class="form-text">Выберите до 12 навыков.</div>
            </fieldset>

            <div class="mb-4">
                <label for="attachment" class="form-label">Техническое задание <span class="text-secondary fw-normal">(необязательно)</span></label>
                <input id="attachment" type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror"
                       accept=".pdf,.jpg,.jpeg,.png,.webp" aria-describedby="attachment-help">
                <div id="attachment-help" class="form-text">PDF, JPG, PNG или WebP до 4 МБ.</div>
                @if ($order->attachment)
                    <a class="d-inline-block mt-2" href="{{ route('orders.attachment', $order) }}">Скачать текущий файл</a>
                    <div class="form-check mt-2">
                        <input id="remove-attachment" type="checkbox" name="remove_attachment" value="1" class="form-check-input"
                               @checked($value('remove_attachment'))>
                        <label for="remove-attachment" class="form-check-label">Удалить текущий файл</label>
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">{{ $order->exists ? 'Сохранить изменения' : 'Опубликовать заказ' }}</button>
        </form>
    </div>
@endsection
