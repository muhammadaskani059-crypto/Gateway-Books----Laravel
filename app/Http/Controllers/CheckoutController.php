<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('checkout');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:cod'],
            'cart' => ['required', 'string'],
        ]);

        $cart = json_decode($validated['cart'], true);

        if (!is_array($cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is invalid. Please review it and try again.',
            ]);
        }

        $cartValidator = Validator::make(['items' => $cart], [
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'distinct', 'exists:book,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($cartValidator->fails()) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart has invalid items. Please review it and try again.',
            ]);
        }

        $bookIds = collect($cart)->pluck('id')->map(fn ($id) => (int) $id);
        $books = Book::whereIn('id', $bookIds)
            ->where('status', 'ACTIVE')
            ->get()
            ->keyBy('id');

        if ($books->count() !== $bookIds->count()) {
            throw ValidationException::withMessages([
                'cart' => 'One or more books are no longer available. Please review your cart.',
            ]);
        }

        foreach ($books as $book) {
            if (!is_numeric($book->price) || $book->price < 0) {
                throw ValidationException::withMessages([
                    'cart' => 'A book in your cart has an invalid price. Please contact us.',
                ]);
            }
        }

        $order = DB::transaction(function () use ($validated, $cart, $books) {
            $total = collect($cart)->sum(function ($item) use ($books) {
                return (float) $books[(int) $item['id']]->price * (int) $item['qty'];
            });

            $order = Order::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'country' => $validated['country'],
                'address' => $validated['address'],
                'total' => $total,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $book = $books[(int) $item['id']];

                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'name' => $book->title,
                    'price' => $book->price,
                    'qty' => (int) $item['qty'],
                ]);
            }

            return $order;
        });

        $order->load('items');

        return view('checkout-success', compact('order'));
    }
}
