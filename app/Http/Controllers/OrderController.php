<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use RuntimeException;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $category = is_string($category) && ctype_digit($category) ? (int) $category : null;
        $query = $request->query('q');
        $query = is_string($query) ? mb_substr(trim($query), 0, 100) : '';

        $orders = Order::with(['category', 'skills'])
            ->when($category, fn ($orders) => $orders->where('category_id', $category))
            ->when($query !== '', fn ($orders) => $orders->where('title', 'like', '%' . $query . '%'))
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'categories' => Category::orderBy('name')->get(),
            'category' => $category,
            'query' => $query,
        ]);
    }

    public function create()
    {
        return $this->form(new Order());
    }

    public function store(Request $request)
    {
        $order = $this->save($request, new Order());

        return to_route('orders.show', $order)->with('success', 'Заказ опубликован.');
    }

    public function show(Order $order)
    {
        return view('orders.show', ['order' => $order->load(['category', 'skills'])]);
    }

    public function edit(Order $order)
    {
        return $this->form($order->load('skills'));
    }

    public function update(Request $request, Order $order)
    {
        $this->save($request, $order);

        return to_route('orders.show', $order)->with('success', 'Изменения заказа сохранены.');
    }

    public function destroy(Order $order)
    {
        $attachment = DB::transaction(function () use ($order) {
            $lockedOrder = Order::lockForUpdate()->findOrFail($order->id);
            $lockedOrder->delete();

            return $lockedOrder->attachment;
        });

        if ($attachment) {
            Storage::disk('local')->delete($attachment);
        }

        return to_route('orders.index')->with('warning', 'Заказ удалён.');
    }

    public function attachment(Order $order)
    {
        $disk = Storage::disk('local');

        if (!$order->attachment || !$disk->exists($order->attachment)) {
            return to_route('orders.show', $order)->with('warning', 'Файл технического задания недоступен.');
        }

        $extension = pathinfo($order->attachment, PATHINFO_EXTENSION);

        return $disk->download($order->attachment, "brief-{$order->id}.{$extension}", [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function form(Order $order)
    {
        return view('orders.form', [
            'order' => $order,
            'categories' => Category::orderBy('name')->get(),
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    private function save(Request $request, Order $order): Order
    {
        $data = $request->validate([
            'title' => 'required|string|min:5|max:120',
            'description' => 'required|string|min:20|max:5000',
            'budget' => 'required|integer|min:100|max:10000000',
            'deadline' => 'required|date_format:Y-m-d|after_or_equal:2000-01-01|before_or_equal:2099-12-31',
            'category_id' => 'required|integer|exists:categories,id',
            'skills' => 'nullable|array|max:12',
            'skills.*' => 'required|integer|distinct|exists:skills,id',
            'attachment' => ['nullable', File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp'])->max(4096)],
            'remove_attachment' => 'nullable|boolean',
        ], [
            'title.*' => 'Введите название длиной от 5 до 120 символов.',
            'description.*' => 'Введите описание длиной от 20 до 5000 символов.',
            'budget.*' => 'Укажите целый бюджет от 100 до 10 000 000 ₽.',
            'deadline.*' => 'Укажите дату в диапазоне с 2000 по 2099 год.',
            'category_id.*' => 'Выберите категорию из списка.',
            'skills.*' => 'Можно выбрать до 12 навыков из списка.',
            'skills.*.*' => 'Проверьте выбранные навыки. Каждый навык можно выбрать один раз.',
            'attachment.*' => 'Прикрепите PDF, JPG, PNG или WebP размером до 4 МБ.',
            'remove_attachment.*' => 'Проверьте отметку об удалении файла.',
        ]);

        $disk = Storage::disk('local');
        $newAttachment = null;

        if ($request->hasFile('attachment')) {
            $newAttachment = $request->file('attachment')->store('order-attachments', 'local');
            if (!$newAttachment) {
                throw new RuntimeException('Не удалось сохранить файл заказа.');
            }
        }

        try {
            [$savedOrder, $oldAttachment] = DB::transaction(function () use ($order, $data, $newAttachment) {
                $savedOrder = $order->exists ? Order::lockForUpdate()->findOrFail($order->id) : $order;
                $oldAttachment = $savedOrder->attachment;
                $savedOrder->fill(Arr::only($data, ['title', 'description', 'budget', 'deadline', 'category_id']));

                if ($newAttachment || !empty($data['remove_attachment'])) {
                    $savedOrder->attachment = $newAttachment;
                }

                $savedOrder->save();
                $savedOrder->skills()->sync($data['skills'] ?? []);

                return [$savedOrder, $oldAttachment];
            });
        } catch (Throwable $exception) {
            if ($newAttachment) {
                $disk->delete($newAttachment);
            }

            throw $exception;
        }

        if ($oldAttachment && $oldAttachment !== $savedOrder->attachment) {
            $disk->delete($oldAttachment);
        }

        return $savedOrder;
    }
}
